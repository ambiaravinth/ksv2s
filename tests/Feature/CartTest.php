<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_user_can_add_update_and_remove_their_own_cart_items(): void
    {
        $product = $this->createProduct();
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);
        $otherUser = User::factory()->create(['role' => User::ROLE_NORMAL]);

        $this->actingAs($user)
            ->post(route('cart.items.store', $product))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)
            ->post(route('cart.items.store', $product))
            ->assertRedirect(route('cart.index'));
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)
            ->get(route('products'))
            ->assertSee('View cart, 2 items', false);

        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('value="2"', false)
            ->assertSee('₹50.00');

        $this->actingAs($otherUser)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Your cart is waiting')
            ->assertDontSee($product->name);

        $this->actingAs($otherUser)
            ->patch(route('cart.items.update', $product), ['quantity' => 4])
            ->assertNotFound();

        $this->actingAs($user)
            ->patch(route('cart.items.update', $product), ['quantity' => 3])
            ->assertRedirect(route('cart.index'));
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $this->actingAs($user)
            ->delete(route('cart.items.destroy', $product))
            ->assertRedirect(route('cart.index'));
        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_purchase_actions_show_login_prompts_to_guests_and_are_hidden_from_admins(): void
    {
        $product = $this->createProduct();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->get(route('products'))
            ->assertOk()
            ->assertDontSee(route('cart.index'), false)
            ->assertSee('Add to cart')
            ->assertSee('Buy now')
            ->assertSee('data-auth-open="login"', false)
            ->assertSee('data-purchase-intent="add_to_cart"', false)
            ->assertSee('data-purchase-intent="buy_now"', false);
        $this->get(route('cart.index'))
            ->assertRedirect(route('login'));

        $normalUser = User::factory()->create(['role' => User::ROLE_NORMAL]);
        $this->actingAs($normalUser)
            ->get(route('products'))
            ->assertOk()
            ->assertSee(route('cart.index'), false)
            ->assertSee('Add to cart')
            ->assertSee(route('cart.place-order', $product), false);

        $this->actingAs($admin)
            ->get(route('products'))
            ->assertOk()
            ->assertDontSee(route('cart.index'), false)
            ->assertDontSee('Add to cart')
            ->assertDontSee('Buy now');

        $this->actingAs($admin)
            ->get(route('cart.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('cart.items.store', $product))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('cart.place-order', $product))
            ->assertForbidden();
    }

    public function test_buy_now_opens_a_product_specific_place_order_page_without_creating_an_order(): void
    {
        $product = $this->createProduct();
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);

        $this->actingAs($user)
            ->get(route('cart.place-order', $product))
            ->assertOk()
            ->assertSee('Place your order')
            ->assertSee($product->name)
            ->assertSee('₹25.00')
            ->assertSee('No order has been submitted.')
            ->assertSee('Place order · Coming soon');

        $this->assertSame(0, CartItem::query()->count());
    }

    public function test_successful_login_resumes_guest_add_to_cart_action(): void
    {
        $product = $this->createProduct();
        $user = User::factory()->create([
            'email' => 'cart-login@example.com',
            'password' => 'secret-password',
            'role' => User::ROLE_NORMAL,
        ]);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret-password',
            'purchase_intent' => 'add_to_cart',
            'purchase_product_id' => $product->id,
        ])->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_successful_login_resumes_guest_buy_now_action(): void
    {
        $product = $this->createProduct();
        $user = User::factory()->create([
            'email' => 'buy-now-login@example.com',
            'password' => 'secret-password',
            'role' => User::ROLE_NORMAL,
        ]);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret-password',
            'purchase_intent' => 'buy_now',
            'purchase_product_id' => $product->id,
        ])->assertRedirect(route('cart.place-order', $product));

        $this->assertSame(0, CartItem::query()->count());
    }

    public function test_failed_login_preserves_the_pending_purchase_action(): void
    {
        $product = $this->createProduct();

        $this->post(route('login.submit'), [
            'email' => 'cart-login@example.com',
            'password' => 'incorrect-password',
            'purchase_intent' => 'buy_now',
            'purchase_product_id' => $product->id,
        ])->assertRedirect(route('home', ['auth' => 'login']));

        $this->get(route('home', ['auth' => 'login']))
            ->assertSee('value="buy_now"', false)
            ->assertSee('value="'.$product->id.'"', false)
            ->assertSee('id="auth-purchase-note"', false);
    }

    public function test_inactive_products_cannot_be_added_or_bought(): void
    {
        $product = $this->createProduct(['is_active' => false]);
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);

        $this->actingAs($user)
            ->post(route('cart.items.store', $product))
            ->assertNotFound();

        $this->actingAs($user)
            ->get(route('cart.place-order', $product))
            ->assertNotFound();

        $this->assertSame(0, CartItem::query()->count());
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
