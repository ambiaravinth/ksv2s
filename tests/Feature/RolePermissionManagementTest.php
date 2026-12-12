<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RolePermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_roles_permissions_and_assign_them_to_users(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.roles'))
            ->assertOk()
            ->assertSee('Create a role');
        $this->get(route('admin.permissions'))
            ->assertOk()
            ->assertSee('Create a permission');

        $this->post(route('admin.roles.store'), ['name' => 'Reports Reviewer'])
            ->assertRedirect(route('admin.roles'));
        $role = Role::where('key', 'reports-reviewer')->firstOrFail();

        $this->post(route('admin.permissions.store'), [
            'key' => 'reports.export',
            'name' => 'Export reports',
            'description' => 'Allow report exports.',
        ])->assertRedirect(route('admin.permissions'));
        $permission = Permission::where('key', 'reports.export')->firstOrFail();

        $this->put(route('admin.roles.update-permissions', $role), [
            'permissions' => [$permission->id],
        ])->assertRedirect(route('admin.roles'));

        $this->put(route('admin.roles.update-name', $role), [
            'name' => 'Report Managers',
        ])->assertRedirect(route('admin.roles'));

        $this->post(route('admin.users.store'), [
            'name' => 'Report User',
            'email' => 'report@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'role' => $role->key,
        ])->assertRedirect(route('admin.users'));

        $user = User::where('email', 'report@example.com')->firstOrFail();
        $this->assertSame('Report Managers', $user->roleLabel());
        $this->assertTrue($user->hasPermission('reports.export'));

        $this->delete(route('admin.roles.destroy', $role))
            ->assertSessionHasErrors('role');

        $this->patch(route('admin.users.assign-role', $user), [
            'role' => User::ROLE_NORMAL,
        ])->assertRedirect(route('admin.users'));

        $this->delete(route('admin.roles.destroy', $role))
            ->assertRedirect(route('admin.roles'));
        $this->delete(route('admin.permissions.destroy', $permission))
            ->assertRedirect(route('admin.permissions'));

        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
        $this->assertDatabaseMissing('permissions', ['id' => $permission->id]);
    }

    public function test_admin_cannot_manage_superadmin_users_or_grant_superadmin_permissions(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);
        $customRole = Role::create([
            'key' => 'auditor',
            'name' => 'Auditor',
            'is_system' => false,
        ]);
        $superadminPermission = Permission::where('key', User::PERMISSION_MANAGE_SUPERADMINS)->firstOrFail();
        $customPermission = Permission::create([
            'key' => 'superadmin.audit',
            'name' => 'Superadmin audit',
            'is_system' => false,
        ]);
        Role::where('key', User::ROLE_SUPERADMIN)->firstOrFail()->permissions()->attach($customPermission);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $superadmin), [
                'name' => 'Changed name',
                'email' => $superadmin->email,
            ])
            ->assertForbidden();

        $this->put(route('admin.roles.update-permissions', Role::where('key', User::ROLE_SUPERADMIN)->firstOrFail()), [
            'permissions' => [$superadminPermission->id],
        ])->assertForbidden();

        $this->put(route('admin.roles.update-permissions', $customRole), [
            'permissions' => [$superadminPermission->id],
        ])->assertSessionHasErrors('permissions');

        $this->put(route('admin.permissions.update', $customPermission), [
            'name' => 'Changed audit',
            'description' => 'Changed.',
        ])->assertForbidden();
        $this->delete(route('admin.permissions.destroy', $customPermission))
            ->assertForbidden();

        $this->assertDatabaseMissing('permission_role', [
            'role_id' => $customRole->id,
            'permission_id' => $superadminPermission->id,
        ]);
    }

    public function test_admin_cannot_remove_their_own_role_management_permissions(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $role = Role::where('key', User::ROLE_ADMIN)->firstOrFail();
        $onlyDashboard = Permission::where('key', User::PERMISSION_ADMIN_DASHBOARD)->value('id');

        $this->actingAs($admin)
            ->put(route('admin.roles.update-permissions', $role), [
                'permissions' => [$onlyDashboard],
            ])
            ->assertSessionHasErrors('permissions');

        $this->assertTrue($admin->fresh()->hasPermission(User::PERMISSION_MANAGE_ROLES));
    }

    public function test_assigned_permissions_gate_each_admin_section(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $role = Role::where('key', User::ROLE_ADMIN)->firstOrFail();
        $remainingPermissionIds = $role->permissions()
            ->where('permissions.key', '!=', 'products.manage')
            ->pluck('permissions.id')
            ->all();
        $role->permissions()->sync($remainingPermissionIds);

        $this->actingAs($admin->fresh())
            ->get(route('admin.products'))
            ->assertForbidden();

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_cannot_demote_or_deactivate_their_own_account(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('admin.users.assign-role', $admin), ['role' => User::ROLE_NORMAL])
            ->assertForbidden();

        $this->patch(route('admin.users.deactivate', $admin))
            ->assertForbidden();

        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_superadmin_permissions_cannot_remove_the_last_superadmin_controls(): void
    {
        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);
        $role = Role::where('key', User::ROLE_SUPERADMIN)->firstOrFail();
        $dashboardPermissionId = Permission::where('key', User::PERMISSION_ADMIN_DASHBOARD)->value('id');

        $this->actingAs($superadmin)
            ->put(route('admin.roles.update-permissions', $role), [
                'permissions' => [$dashboardPermissionId],
            ])
            ->assertSessionHasErrors('permissions');

        $this->assertTrue($superadmin->fresh()->hasPermission(User::PERMISSION_MANAGE_ROLES));
    }

    public function test_admin_can_edit_deactivate_and_reactivate_users(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user = User::factory()->unverified()->create();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Updated User',
                'email' => 'updated@example.com',
                'password' => 'new-secret-password',
                'password_confirmation' => 'new-secret-password',
            ])
            ->assertRedirect(route('admin.users'));

        $user->refresh();
        $this->assertSame('Updated User', $user->name);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, \Illuminate\Auth\Notifications\VerifyEmail::class);

        $this->patch(route('admin.users.assign-role', $user), [
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('admin.users'));
        $this->assertSame(User::ROLE_ADMIN, $user->fresh()->role);

        $this->patch(route('admin.users.deactivate', $user))
            ->assertRedirect(route('admin.users'));
        $this->assertFalse($user->fresh()->is_active);

        $this->post(route('logout.submit'))->assertRedirect(route('home'));

        $this->post(route('login.submit'), [
            'email' => 'updated@example.com',
            'password' => 'new-secret-password',
        ])->assertSessionHasErrors('email');

        $this->actingAs($admin)
            ->patch(route('admin.users.activate', $user))
            ->assertRedirect(route('admin.users'));
        $this->assertTrue($user->fresh()->is_active);
    }
}
