<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_user_sign_in_always_redirects_to_home_and_cannot_open_admin_pages(): void
    {
        Role::query()
            ->where('key', User::ROLE_NORMAL)
            ->firstOrFail()
            ->permissions()
            ->attach(Permission::query()->where('key', User::PERMISSION_ADMIN_DASHBOARD)->firstOrFail());
        $user = User::factory()->create([
            'email' => 'normal@example.com',
            'password' => 'secret-password',
            'role' => User::ROLE_NORMAL,
        ]);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee("Sorry, you don't have permission");
    }

    public function test_custom_roles_land_on_the_admin_dashboard_and_only_access_assigned_sections(): void
    {
        $roleManager = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($roleManager)
            ->post(route('admin.roles.store'), ['name' => 'Staff'])
            ->assertRedirect(route('admin.roles'));

        $staffRole = Role::query()->where('key', 'staff')->firstOrFail();
        $ordersPermission = Permission::query()->where('key', 'orders.manage')->firstOrFail();
        $this->put(route('admin.roles.update-permissions', $staffRole), [
            'permissions' => [$ordersPermission->id],
        ])->assertRedirect(route('admin.roles'));

        $this->assertTrue($staffRole->fresh()->permissions->contains('key', User::PERMISSION_ADMIN_DASHBOARD));
        $this->assertTrue($staffRole->fresh()->permissions->contains('key', 'orders.manage'));
        $this->assertFalse($staffRole->fresh()->permissions->contains('key', 'products.manage'));

        $staff = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => 'secret-password',
            'role' => $staffRole->key,
        ]);
        $this->post(route('logout.submit'))->assertRedirect(route('home'));

        $this->post(route('login.submit'), [
            'email' => $staff->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Recent orders')
            ->assertSee('Order status overview')
            ->assertSee('Orders')
            ->assertDontSee('Stock overview')
            ->assertDontSee('Catalog products')
            ->assertDontSee('Product catalog')
            ->assertDontSee('User accounts')
            ->assertDontSee('Website settings')
            ->assertDontSee('View website')
            ->assertDontSee('View public website')
            ->assertDontSee('Restricted workspace.');
        $this->get(route('admin.orders'))->assertOk();
        $this->get(route('admin.products'))->assertForbidden();
        $this->get(route('cart.index'))->assertForbidden();
        $this->get(route('products'))
            ->assertOk()
            ->assertDontSee('Add to cart');
    }

    public function test_unknown_pages_show_a_friendly_not_found_page(): void
    {
        $this->get('/page-that-does-not-exist')
            ->assertNotFound()
            ->assertSee("We couldn't find that page");
    }

    public function test_service_outages_show_a_friendly_maintenance_page(): void
    {
        Route::get('/test-maintenance-page', fn () => abort(503));

        $this->get('/test-maintenance-page')
            ->assertStatus(503)
            ->assertSee("We'll be back soon");
    }

    public function test_remember_me_sign_in_sets_the_users_remember_token(): void
    {
        $user = User::factory()->create([
            'email' => 'remember@example.com',
            'password' => 'secret-password',
            'role' => User::ROLE_NORMAL,
        ]);

        $this->get(route('home'))->assertSee('name="remember" value="1"', false);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'secret-password',
            'remember' => '1',
        ])->assertRedirect(route('home'));

        $this->assertNotNull($user->fresh()->getRememberToken());
    }

    public function test_public_header_shows_sign_in_only_to_guests(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);

        $this->get(route('home'))
            ->assertSee('Sign in')
            ->assertSee('data-auth-open="login"', false);
        $this->get(route('products'))
            ->assertSee('Sign in')
            ->assertSee('data-auth-open="login"', false);

        $this->actingAs($user)->get(route('home'))
            ->assertSee('Sign out')
            ->assertDontSee('data-auth-open="login"', false)
            ->assertDontSee('id="auth-dialog"', false);
        $this->get(route('products'))
            ->assertSee('Sign out')
            ->assertDontSee('data-auth-open="login"', false)
            ->assertDontSee('id="auth-dialog"', false);
    }

    public function test_logout_invalidates_the_session_and_restores_the_sign_in_button(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);

        $this->actingAs($user)
            ->post(route('logout.submit'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->get(route('home'))
            ->assertSee('Sign in')
            ->assertSee('data-auth-open="login"', false);
    }

    public function test_authenticated_users_are_redirected_away_from_login_and_registration_pages(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('home'));
        $this->get(route('register'))
            ->assertRedirect(route('home'));
    }
}
