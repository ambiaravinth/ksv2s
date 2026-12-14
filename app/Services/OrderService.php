<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * @param  array<int, int>  $products  Product IDs mapped to quantities.
     */
    public function createPendingOrder(User $user, array $products): Order
    {
        return DB::transaction(function () use ($user, $products): Order {
            $order = $user->orders()->create([
                'order_number' => 'T-'.(string) Str::uuid(),
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->mobile,
                'delivery_address' => $user->address,
                'delivery_landmark' => $user->landmark,
                'delivery_pincode' => $user->pincode,
                'total' => '0.00',
                'currency' => 'INR',
                'status' => Order::STATUS_NEW,
                'payment_status' => Order::PAYMENT_PENDING,
                'cashfree_order_id' => null,
                'gateway_idempotency_key' => (string) Str::uuid(),
            ]);

            $total = 0;

            foreach ($products as $productId => $quantity) {
                $product = Product::query()
                    ->whereKey($productId)
                    ->lockForUpdate()
                    ->firstOrFail();
                abort_unless($product->is_active, 404);

                $unitPrice = (float) $product->price;
                $lineTotal = round($unitPrice * $quantity, 2);
                $total += $lineTotal;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'brand' => $product->brand,
                    'pack_size' => $product->pack_size,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ]);
            }

            if ($total < 1) {
                throw ValidationException::withMessages([
                    'payment' => 'The minimum Cashfree order total is ₹1.00.',
                ]);
            }

            $order->order_number = \sprintf('KSV-%s-%08d', now()->format('Ymd'), $order->id);
            $order->cashfree_order_id = $order->order_number;
            $order->total = number_format($total, 2, '.', '');
            $order->saveOrFail();

            return $order->load('items');
        });
    }
}
