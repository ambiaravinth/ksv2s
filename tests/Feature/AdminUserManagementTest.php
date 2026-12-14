<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PromoteConfiguredSuperadminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_user_cannot_access_the_admin_workspace(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_create_normal_users_and_admins(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $roleId = Role::where('key', User::ROLE_ADMIN)->value('id');
        $permissionId = Permission::where('key', User::PERMISSION_USERS_VIEW)->value('id');
        $this->assertDatabaseHas('permission_role', [
            'role_id' => $roleId,
            'permission_id' => $permissionId,
        ]);
        $this->assertTrue($admin->hasPermission(User::PERMISSION_USERS_VIEW));

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Normal users')
            ->assertSee('Superadmins');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->newUserData('normal@example.com', User::ROLE_NORMAL))
            ->assertRedirect(route('admin.users'));

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->newUserData('admin@example.com', User::ROLE_ADMIN))
            ->assertRedirect(route('admin.users'));

        $this->assertDatabaseHas('users', ['email' => 'normal@example.com', 'role' => User::ROLE_NORMAL]);
        $this->assertDatabaseHas('users', ['email' => 'admin@example.com', 'role' => User::ROLE_ADMIN]);
    }

    public function test_admin_cannot_create_a_superadmin(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from(route('admin.users'))
            ->post(route('admin.users.store'), $this->newUserData('root@example.com', User::ROLE_SUPERADMIN))
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'root@example.com']);
    }

    public function test_superadmin_can_create_another_superadmin(): void
    {
        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);

        $this->actingAs($superadmin)
            ->post(route('admin.users.store'), $this->newUserData('root@example.com', User::ROLE_SUPERADMIN))
            ->assertRedirect(route('admin.users'));

        $this->assertDatabaseHas('users', ['email' => 'root@example.com', 'role' => User::ROLE_SUPERADMIN]);
    }

    public function test_configured_existing_user_can_be_promoted_to_superadmin_by_seeder(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_NORMAL]);
        Config::set('roles.superadmin_email', $user->email);

        app(PromoteConfiguredSuperadminSeeder::class)->run();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => User::ROLE_SUPERADMIN,
        ]);
    }

    public function test_admin_can_sign_in_and_reach_the_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret-password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->post(route('login.submit'), [
            'email' => $admin->email,
            'password' => 'secret-password',
        ])
            ->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Catalog products')
            ->assertSee('User accounts')
            ->assertSee('Orders')
            ->assertSee('Website settings')
            ->assertSee('View website');
    }

    /**
     * @return array<string, string>
     */
    private function newUserData(string $email, string $role): array
    {
        return [
            'name' => 'New User',
            'email' => $email,
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => $role,
        ];
    }
}
