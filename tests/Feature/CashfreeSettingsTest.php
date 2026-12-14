<?php

namespace Tests\Feature;

use App\Models\CashfreeSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CashfreeSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmins_can_access_cashfree_settings_and_credentials_are_encrypted(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin)
            ->get(route('admin.website'))
            ->assertOk()
            ->assertDontSee('Cashfree payments');
        $this->actingAs($admin)
            ->put(route('admin.website.cashfree'), [
                'environment' => 'sandbox',
                'app_id' => 'admin-app-id',
                'secret_key' => 'admin-secret',
                'is_enabled' => '1',
            ])
            ->assertForbidden();

        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);
        $this->actingAs($superadmin)
            ->get(route('admin.website'))
            ->assertOk()
            ->assertSee('Cashfree payments')
            ->assertSee('Save Cashfree settings');

        $this->actingAs($superadmin)
            ->put(route('admin.website.cashfree'), [
                'environment' => 'sandbox',
                'app_id' => 'superadmin-app-id',
                'secret_key' => 'superadmin-secret',
                'is_enabled' => '1',
            ])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHas('cashfreeStatus');

        $settings = CashfreeSetting::query()->firstOrFail();
        $this->assertTrue($settings->is_enabled);
        $this->assertSame('superadmin-app-id', $settings->app_id);
        $this->assertSame('superadmin-secret', $settings->secret_key);
        $this->assertNotSame('superadmin-app-id', DB::table('cashfree_settings')->value('app_id'));
        $this->assertNotSame('superadmin-secret', DB::table('cashfree_settings')->value('secret_key'));
    }

    public function test_cashfree_cannot_be_enabled_without_credentials(): void
    {
        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);

        $this->actingAs($superadmin)
            ->from(route('admin.website'))
            ->put(route('admin.website.cashfree'), [
                'environment' => 'production',
                'is_enabled' => '1',
                'secret_key' => 'do-not-flash-this-secret',
            ])
            ->assertRedirect(route('admin.website'))
            ->assertSessionHasErrors('secret_key', null, 'cashfreeSettings');

        $this->assertArrayNotHasKey('secret_key', session()->getOldInput());
        $this->assertDatabaseCount('cashfree_settings', 0);
    }
}
