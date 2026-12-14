<?php

namespace Tests\Feature;

use App\Models\StockItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_remove_stock_materials(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.stocks'))
            ->assertOk()
            ->assertSee('Total materials')
            ->assertSee('Update stock')
            ->assertSee('stock-update-dialog')
            ->assertSee('No stock materials yet.')
            ->assertSee('0 materials');

        $this->post(route('admin.stocks.store'), [
            'name' => 'Dried red chilies',
            'category' => 'Spice',
            'quantity' => '4.500',
            'unit' => 'kg',
            'reorder_level' => '5.000',
        ])->assertRedirect(route('admin.stocks'));

        $stockItem = StockItem::query()->where('name', 'Dried red chilies')->firstOrFail();
        $this->assertSame('4.500', $stockItem->quantity);
        $this->assertTrue($stockItem->isLowStock());

        $this->get(route('admin.stocks'))
            ->assertOk()
            ->assertSee('Dried red chilies')
            ->assertSee('Reorder')
            ->assertSee('1 materials');

        $this->put(route('admin.stocks.update', $stockItem), [
            'name' => 'Red chilies',
            'category' => 'Spice',
            'quantity' => '8',
            'unit' => 'kg',
            'reorder_level' => '5',
        ])->assertRedirect(route('admin.stocks'));

        $stockItem->refresh();
        $this->assertSame('Red chilies', $stockItem->name);
        $this->assertSame('8.000', $stockItem->quantity);
        $this->assertFalse($stockItem->isLowStock());
        $this->assertSame('In stock', $stockItem->statusLabel());

        $this->patch(route('admin.stocks.quantity'), [
            'stock_item_id' => $stockItem->id,
            'stock_item_label' => 'Red chilies - Spice (kg) - ID '.$stockItem->id,
            'quantity' => '6.250',
        ])->assertRedirect(route('admin.stocks'));

        $this->assertSame('6.250', $stockItem->fresh()->quantity);

        $this->delete(route('admin.stocks.destroy', $stockItem))
            ->assertRedirect(route('admin.stocks'));

        $this->assertDatabaseMissing('stock_items', ['id' => $stockItem->id]);
    }

    public function test_stock_quantities_must_be_non_negative_and_use_at_most_three_decimal_places(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $validStockItem = [
            'name' => 'Coriander seeds',
            'category' => 'Spice',
            'quantity' => '1.234',
            'unit' => 'kg',
            'reorder_level' => '2',
        ];

        $this->actingAs($admin)
            ->post(route('admin.stocks.store'), array_merge($validStockItem, ['quantity' => '-1']))
            ->assertSessionHasErrorsIn('createStockItem', ['quantity']);

        $this->post(route('admin.stocks.store'), array_merge($validStockItem, ['reorder_level' => '1.2345']))
            ->assertSessionHasErrorsIn('createStockItem', ['reorder_level']);

        $stockItem = StockItem::query()->create($validStockItem);
        $this->patch(route('admin.stocks.quantity'), [
            'stock_item_id' => $stockItem->id,
            'stock_item_label' => 'Coriander seeds - Spice (kg) - ID '.$stockItem->id,
            'quantity' => '-1',
        ])->assertSessionHasErrorsIn('stockQuantity', ['quantity']);

        $this->assertSame('1.234', $stockItem->fresh()->quantity);
        $this->assertDatabaseCount('stock_items', 1);
    }

    public function test_update_stock_dialog_lists_materials_beyond_the_current_table_page(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        foreach (range(1, 15) as $number) {
            StockItem::query()->create([
                'name' => sprintf('Material %02d', $number),
                'category' => 'Spice',
                'quantity' => '2',
                'unit' => 'kg',
                'reorder_level' => '1',
            ]);
        }

        $lastMaterial = StockItem::query()->create([
            'name' => 'Zulu Oil',
            'category' => 'Oil',
            'quantity' => '8',
            'unit' => 'L',
            'reorder_level' => '2',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.stocks'))
            ->assertOk()
            ->assertSee('data-stock-item-id="'.$lastMaterial->id.'"', false)
            ->assertSee('data-stock-item-label="Zulu Oil - Oil (L)"', false);
    }

    public function test_users_without_stock_management_permission_cannot_access_stock_routes(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);
        $stockItem = StockItem::query()->create([
            'name' => 'Raw honey',
            'category' => 'Sweetener',
            'quantity' => '3',
            'unit' => 'kg',
            'reorder_level' => '1',
        ]);

        $this->actingAs($user)
            ->get(route('admin.stocks'))
            ->assertForbidden();

        $this->post(route('admin.stocks.store'), [
            'name' => 'Cooking oil',
            'category' => 'Oil',
            'quantity' => '2',
            'unit' => 'L',
            'reorder_level' => '1',
        ])->assertForbidden();

        $this->put(route('admin.stocks.update', $stockItem), [
            'name' => 'Changed honey',
            'category' => 'Sweetener',
            'quantity' => '4',
            'unit' => 'kg',
            'reorder_level' => '1',
        ])->assertForbidden();

        $this->patch(route('admin.stocks.quantity'), [
            'stock_item_id' => $stockItem->id,
            'quantity' => '4',
        ])->assertForbidden();

        $this->delete(route('admin.stocks.destroy', $stockItem))
            ->assertForbidden();

        $this->assertDatabaseHas('stock_items', ['id' => $stockItem->id, 'name' => 'Raw honey']);
    }
}
