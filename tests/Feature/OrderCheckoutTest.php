<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\CashfreeSetting;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_buy_now_creates_a_persisted_order_and_starts_a_cashfree_session(): void
    {
        $this->configureCashfree();
        $this->fakeCashfreeCreateOrder('cashfree-session-test');
        $product = $this->createProduct();
        $user = $this->createCustomer();

        $this->actingAs($user)
            ->post(route('cart.place-order.submit', $product))
            ->assertOk()
            ->assertSee('cashfree-session-test')
            ->assertSee('₹25.00');

        $order = Order::query()->with('items')->firstOrFail();
        $this->assertSame('KSV-'.now()->format('Ymd').'-00000001', $order->order_number);
        $this->assertSame(Order::STATUS_NEW, $order->status);
        $this->assertSame(Order::PAYMENT_PENDING, $order->payment_status);
        $this->assertSame('25.00', $order->total);
        $this->assertSame($product->name, $order->items->sole()->product_name);
        $this->assertSame(1, $order->items->sole()->quantity);
        $this->assertSame(0, CartItem::query()->count());

        Http::assertSent(fn ($request): bool => $request->url() === 'https://sandbox.cashfree.com/pg/orders'
            && $request['order_amount'] === 25.0
            && $request['customer_details']['customer_phone'] === '919876543210'
            && $request->hasHeader('x-client-secret', 'test-secret'));
    }

    public function test_cart_checkout_snapshots_all_items_and_clears_the_cart_after_payment_session_creation(): void
    {
        $this->configureCashfree();
        $this->fakeCashfreeCreateOrder('cart-session-test');
        $first = $this->createProduct();
        $second = $this->createProduct(['name' => 'Sesame Bites', 'price' => '10.00']);
        $user = $this->createCustomer();
        $user->cartItems()->create(['product_id' => $first->id, 'quantity' => 2]);
        $user->cartItems()->create(['product_id' => $second->id, 'quantity' => 3]);

        $this->actingAs($user)
            ->post(route('cart.checkout'))
            ->assertOk()
            ->assertSee('cart-session-test')
            ->assertSee('₹80.00');

        $order = Order::query()->with('items')->firstOrFail();
        $this->assertSame('80.00', $order->total);
        $this->assertSame(Order::STATUS_NEW, $order->status);
        $this->assertSame(Order::PAYMENT_PENDING, $order->payment_status);
        $this->assertCount(2, $order->items);
        $this->assertSame(0, CartItem::query()->where('user_id', $user->id)->count());

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin)
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee('<span class="admin-status status-neutral">New</span>', false)
            ->assertSee('Pending');
    }

    public function test_my_orders_is_scoped_to_the_signed_in_customer_and_payment_webhook_confirms_order(): void
    {
        $this->configureCashfree();
        $this->fakeCashfreeCreateOrder('private-session-id');
        $product = $this->createProduct();
        $customer = $this->createCustomer();
        $this->actingAs($customer)->post(route('cart.place-order.submit', $product));
        $order = Order::query()->firstOrFail();

        $this->actingAs($customer)
            ->get(route('my-orders'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee($product->name);

        $otherCustomer = $this->createCustomer(['email' => 'another-customer@example.com']);
        $this->actingAs($otherCustomer)
            ->get(route('my-orders'))
            ->assertOk()
            ->assertDontSee($order->order_number)
            ->assertDontSee($product->name);

        $payload = json_encode([
            'type' => 'PAYMENT_SUCCESS_WEBHOOK',
            'data' => [
                'order' => ['order_id' => $order->cashfree_order_id],
                'payment' => ['payment_status' => 'SUCCESS', 'cf_payment_id' => 'cf-payment-123'],
            ],
        ], JSON_THROW_ON_ERROR);
        $timestamp = '1700000000000';
        $signature = base64_encode(hash_hmac('sha256', $timestamp.$payload, 'test-secret', true));

        $this->call('POST', route('payments.cashfree.webhook'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_TIMESTAMP' => $timestamp,
            'HTTP_X_WEBHOOK_SIGNATURE' => $signature,
        ], $payload)->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => Order::PAYMENT_PAID,
            'status' => Order::STATUS_NEW,
            'cashfree_payment_id' => 'cf-payment-123',
        ]);
    }

    public function test_order_status_requires_a_paid_order_before_fulfillment(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = $this->createCustomer();
        $this->configureCashfree();
        $order = $customer->orders()->create([
            'order_number' => 'KSV-TEST-ORDER',
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->mobile,
            'total' => '25.00',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING_PAYMENT,
            'payment_status' => Order::PAYMENT_PENDING,
            'gateway_idempotency_key' => (string) Str::uuid(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_PROCESSING])
            ->assertRedirect(route('admin.orders'))
            ->assertSessionHasErrors('order');

        $order->markPaid('cf-payment-456');
        $this->actingAs($admin)
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee('data-current-status="new"', false)
            ->assertSee('window.confirm', false)
            ->assertSee('select.form.submit()', false);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertRedirect(route('admin.orders'));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_SHIPPED,
            'payment_status' => Order::PAYMENT_PAID,
        ]);
    }

    public function test_invalid_cashfree_webhook_signature_cannot_mark_an_order_paid(): void
    {
        $this->configureCashfree();
        $customer = $this->createCustomer();
        $order = $customer->orders()->create([
            'order_number' => 'KSV-TEST-INVALID',
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->mobile,
            'total' => '25.00',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING_PAYMENT,
            'payment_status' => Order::PAYMENT_PENDING,
            'cashfree_order_id' => 'KSV-TEST-INVALID',
            'gateway_idempotency_key' => (string) Str::uuid(),
        ]);
        $payload = json_encode([
            'data' => [
                'order' => ['order_id' => $order->cashfree_order_id],
                'payment' => ['payment_status' => 'SUCCESS'],
            ],
        ], JSON_THROW_ON_ERROR);

        $this->call('POST', route('payments.cashfree.webhook'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_TIMESTAMP' => '1700000000000',
            'HTTP_X_WEBHOOK_SIGNATURE' => 'not-a-valid-signature',
        ], $payload)->assertBadRequest();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => Order::PAYMENT_PENDING,
        ]);
    }

    public function test_order_return_confirms_payment_from_cashfree_instead_of_trusting_query_parameters(): void
    {
        $this->configureCashfree();
        Http::fake([
            'sandbox.cashfree.com/pg/orders/KSV-TEST-RETURN' => Http::response([
                'order_status' => 'PAID',
            ]),
        ]);
        $customer = $this->createCustomer();
        $order = $customer->orders()->create([
            'order_number' => 'KSV-TEST-RETURN',
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->mobile,
            'total' => '25.00',
            'currency' => 'INR',
            'status' => Order::STATUS_PENDING_PAYMENT,
            'payment_status' => Order::PAYMENT_PENDING,
            'cashfree_order_id' => 'KSV-TEST-RETURN',
            'gateway_idempotency_key' => (string) Str::uuid(),
        ]);

        $this->actingAs($customer)
            ->get(route('payments.cashfree.return', $order->order_number))
            ->assertRedirect(route('my-orders'))
            ->assertSessionHas('status', 'Payment received. Your order is confirmed.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => Order::PAYMENT_PAID,
            'status' => Order::STATUS_NEW,
        ]);
    }

    private function fakeCashfreeCreateOrder(string $sessionId): void
    {
        Http::fake([
            'sandbox.cashfree.com/pg/orders' => fn ($request) => Http::response([
                'order_id' => $request['order_id'],
                'payment_session_id' => $sessionId,
            ]),
        ]);
    }

    private function configureCashfree(): void
    {
        CashfreeSetting::query()->create([
            'is_enabled' => true,
            'environment' => 'sandbox',
            'app_id' => 'test-app-id',
            'secret_key' => 'test-secret',
        ]);
    }

    private function createCustomer(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => User::ROLE_NORMAL,
            'mobile' => '+919876543210',
            'address' => '1 Market Road',
            'pincode' => '600001',
        ], $attributes));
    }

    private function createProduct(array $attributes = []): Product
    {
        return Product::query()->create(array_merge([
            'name' => 'Cardamom Cookies',
            'brand' => 'Kitchen Co',
            'color' => 'Classic',
            'description' => 'Freshly baked with cardamom.',
            'pack_size' => '100 g',
            'price' => '25.00',
            'is_active' => true,
        ], $attributes));
    }
}
