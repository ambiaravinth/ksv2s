<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Permission;
use App\Models\Role;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_order_status_and_stock_quantity_overviews(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $orderStatuses = [
            Order::STATUS_PENDING_PAYMENT,
            Order::STATUS_NEW,
            Order::STATUS_PROCESSING,
            Order::STATUS_SHIPPED,
            Order::STATUS_DELIVERED,
            Order::STATUS_CANCELLED,
        ];

        foreach ($orderStatuses as $index => $status) {
            Order::query()->create([
                'order_number' => 'DASH-'.$index,
                'customer_name' => 'Dashboard customer '.$index,
                'customer_email' => 'dashboard'.$index.'@example.com',
                'customer_phone' => '9876543210',
                'total' => '125.00',
                'gateway_idempotency_key' => (string) Str::uuid(),
                'status' => $status,
                'payment_status' => $status === Order::STATUS_PENDING_PAYMENT
                    ? Order::PAYMENT_PENDING
                    : Order::PAYMENT_PAID,
            ]);
        }

        StockItem::query()->create([
            'name' => 'Dried chilies',
            'category' => 'Spice',
            'quantity' => '19.999',
            'unit' => 'kg',
            'reorder_level' => '1.000',
        ]);
        StockItem::query()->create([
            'name' => 'Raw honey',
            'category' => 'Sweetener',
            'quantity' => '20.000',
            'unit' => 'kg',
            'reorder_level' => '1.000',
        ]);
        StockItem::query()->create([
            'name' => 'Coriander',
            'category' => 'Spice',
            'quantity' => '100.000',
            'unit' => 'kg',
            'reorder_level' => '1.000',
        ]);
        StockItem::query()->create([
            'name' => 'Cooking oil',
            'category' => 'Oil',
            'quantity' => '100.001',
            'unit' => 'L',
            'reorder_level' => '1.000',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Order status overview')
            ->assertSee('Pending payment')
            ->assertSee('Processing')
            ->assertSee('Delivered')
            ->assertSee('dashboard-order-status--new', false)
            ->assertSee('Stock overview')
            ->assertSee('Total quantity on hand')
            ->assertSee('139.999')
            ->assertSee('100.001')
            ->assertSee('Low · below 20')
            ->assertSee('Normal · 20 to 100')
            ->assertSee('Good · above 100')
            ->assertSee('dashboard-material-chart-row--low', false)
            ->assertSee('dashboard-material-chart-row--normal', false)
            ->assertSee('dashboard-material-chart-row--good', false)
            ->assertDontSee('Restricted workspace.');

        $content = $response->getContent();
        $catalogPosition = strpos($content, 'Catalog products');
        $this->assertLessThan($catalogPosition, strpos($content, 'Order status overview'));
        $this->assertLessThan($catalogPosition, strpos($content, 'Stock overview'));
        $this->assertSame(1, substr_count($content, 'dashboard-material-chart-row--low'));
        $this->assertSame(2, substr_count($content, 'dashboard-material-chart-row--normal'));
        $this->assertSame(1, substr_count($content, 'dashboard-material-chart-row--good'));
    }

    public function test_dashboard_material_chart_includes_all_stock_items(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        foreach (range(1, 8) as $number) {
            StockItem::query()->create([
                'name' => 'Material '.$number,
                'category' => 'Spice',
                'quantity' => (string) ($number * 10),
                'unit' => 'kg',
                'reorder_level' => '5',
            ]);
        }

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Material 8');

        $this->assertSame(8, substr_count($response->getContent(), 'dashboard-material-chart-row--'));
    }

    public function test_dashboard_only_shows_stock_overview_to_roles_with_stock_permission(): void
    {
        $role = Role::query()->create([
            'key' => 'inventory-operator',
            'name' => 'Inventory operator',
            'is_system' => false,
        ]);
        $role->permissions()->attach([
            Permission::query()->where('key', User::PERMISSION_ADMIN_DASHBOARD)->value('id'),
            Permission::query()->where('key', 'stocks.manage')->value('id'),
        ]);
        $inventoryUser = User::factory()->create(['role' => $role->key]);
        StockItem::query()->create([
            'name' => 'Coriander',
            'category' => 'Spice',
            'quantity' => '4',
            'unit' => 'kg',
            'reorder_level' => '2',
        ]);
        Order::query()->create([
            'order_number' => 'HIDDEN-ORDER',
            'customer_name' => 'Orders should not be visible',
            'customer_email' => 'hidden-order@example.com',
            'customer_phone' => '9876543210',
            'total' => '50.00',
            'gateway_idempotency_key' => (string) Str::uuid(),
            'status' => Order::STATUS_NEW,
            'payment_status' => Order::PAYMENT_PAID,
        ]);

        $this->actingAs($inventoryUser)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Stock overview')
            ->assertSee('Coriander')
            ->assertDontSee('Order status overview')
            ->assertDontSee('Recent orders')
            ->assertDontSee('Orders should not be visible');
    }
}
