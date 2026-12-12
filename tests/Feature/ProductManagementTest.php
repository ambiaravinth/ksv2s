<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_products(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.products'))
            ->assertOk()
            ->assertSee('Honeycomb Flavor Chips')
            ->assertSee('Add a product')
            ->assertSee('Category');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Cardamom Cookies',
                'brand' => 'Kitchen Co',
                'color' => 'Cocoa',
                'description' => 'Freshly baked cookies with a hint of cardamom.',
                'pack_size' => '100 g',
                'price' => '24.50',
                'sort_order' => 6,
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('cookies.png'),
            ])
            ->assertRedirect(route('admin.products'));

        $product = Product::query()->where('name', 'Cardamom Cookies')->firstOrFail();
        $imagePath = $product->image_path;

        $this->assertSame('Kitchen Co', $product->brand);
        $this->assertSame('Cocoa', $product->color);
        $this->assertSame('24.50', $product->price);
        $this->assertTrue($product->is_active);
        Storage::disk('public')->assertExists($imagePath);

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name' => 'Cardamom Cookie Box',
                'brand' => 'Kitchen Co',
                'color' => 'Cocoa',
                'description' => 'A refreshed product description.',
                'pack_size' => '120 g',
                'price' => '29.00',
                'sort_order' => 6,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products'));

        $product->refresh();
        $this->assertSame('Cardamom Cookie Box', $product->name);
        $this->assertSame('29.00', $product->price);
        $this->assertSame($imagePath, $product->image_path);

        $this->get(route('products'))
            ->assertSee('Cardamom Cookie Box')
            ->assertSee('max="29.00"', false);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_product_pagination_previous_and_next_use_button_styles(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        foreach (range(1, 16) as $number) {
            Product::create([
                'name' => 'Product '.$number,
                'brand' => 'Kitchen Co',
                'color' => 'Classic',
                'description' => 'A sample product.',
                'pack_size' => '100 g',
                'price' => '12.50',
                'is_active' => true,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.products'))
            ->assertOk()
            ->assertSee('<span class="admin-pagination-button" aria-disabled="true">&laquo; Previous</span>', false)
            ->assertSee('rel="next">Next &raquo;</a>', false);

        $this->get(route('admin.products', ['page' => 2]))
            ->assertOk()
            ->assertSee('rel="prev">&laquo; Previous</a>', false)
            ->assertSee('<span class="admin-pagination-button" aria-disabled="true">Next &raquo;</span>', false);

        User::factory()->count(20)->create();

        $this->get(route('admin.users'))
            ->assertOk()
            ->assertSee('<span class="admin-pagination-button" aria-disabled="true">&laquo; Previous</span>', false)
            ->assertSee('rel="next">Next &raquo;</a>', false);
    }

    public function test_public_catalog_uses_active_database_products_for_cards_and_filters(): void
    {
        Product::create([
            'name' => 'Lavender Tea',
            'brand' => 'Garden House',
            'color' => 'Lavender',
            'description' => 'A fragrant herbal tea.',
            'pack_size' => '20 bags',
            'price' => '18.75',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Product::create([
            'name' => 'Hidden Sample',
            'brand' => 'Internal',
            'color' => 'Invisible',
            'description' => 'This item is not listed.',
            'pack_size' => '1 unit',
            'price' => '99.00',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $this->get(route('home'))
            ->assertSee('Lavender Tea')
            ->assertDontSee('Hidden Sample');

        $this->get(route('products'))
            ->assertOk()
            ->assertSee('Category')
            ->assertSee('Lavender Tea')
            ->assertSee('value="lavender"', false)
            ->assertSee('data-category="lavender"', false)
            ->assertSee('max="18.75"', false)
            ->assertDontSee('Hidden Sample')
            ->assertDontSee('value="invisible"', false);
    }

    public function test_homepage_shows_the_three_most_recent_active_products(): void
    {
        Product::query()->delete();

        $baseProduct = [
            'brand' => 'Kitchen Co',
            'color' => 'Classic',
            'description' => 'A product for the homepage preview.',
            'pack_size' => '100 g',
            'price' => '12.50',
        ];
        $products = [
            ['name' => 'Older Sesame Mix', 'is_active' => true, 'updated_at' => now()->subDays(3)],
            ['name' => 'Third Newest Crackers', 'is_active' => true, 'updated_at' => now()->subDays(2)],
            ['name' => 'Second Newest Bites', 'is_active' => true, 'updated_at' => now()->subDay()],
            ['name' => 'Newest Mango Crisps', 'is_active' => true, 'updated_at' => now()],
            ['name' => 'Hidden Latest Sample', 'is_active' => false, 'updated_at' => now()->addDay()],
        ];

        foreach ($products as $productData) {
            $product = Product::create(array_merge($baseProduct, $productData));
            DB::table('products')
                ->where('id', $product->id)
                ->update(['updated_at' => $productData['updated_at']]);
        }

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                'Newest Mango Crisps',
                'Second Newest Bites',
                'Third Newest Crackers',
            ])
            ->assertDontSee('Older Sesame Mix')
            ->assertDontSee('Hidden Latest Sample');

        $this->assertSame(3, substr_count($response->getContent(), 'class="home-latest-card"'));
    }

    public function test_users_without_product_management_permission_cannot_manage_products(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);

        $this->actingAs($user)
            ->get(route('admin.products'))
            ->assertForbidden();
    }

    public function test_admin_dashboard_uses_active_product_records(): void
    {
        Product::create([
            'name' => 'Dashboard Product',
            'brand' => 'Kitchen Co',
            'color' => 'Silver',
            'description' => 'Shown to store administrators.',
            'pack_size' => '1 pack',
            'price' => '4.25',
            'is_active' => true,
        ]);
        Product::create([
            'name' => 'Unlisted Dashboard Product',
            'brand' => 'Kitchen Co',
            'color' => 'Gray',
            'description' => 'Hidden from the public catalog.',
            'pack_size' => '1 pack',
            'price' => '4.25',
            'is_active' => false,
        ]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Product')
            ->assertDontSee('Unlisted Dashboard Product')
            ->assertSee('6 active products');
    }
}
