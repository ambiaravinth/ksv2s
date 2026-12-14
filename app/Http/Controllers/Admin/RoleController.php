<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    private const SUPERADMIN_ONLY_PERMISSIONS = [
        User::PERMISSION_MANAGE_SUPERADMINS,
        User::PERMISSION_MANAGE_SUPERADMIN_ROLE,
        User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS,
    ];

    private const SUPERADMIN_REQUIRED_PERMISSIONS = [
        User::PERMISSION_ADMIN_DASHBOARD,
        User::PERMISSION_USERS_VIEW,
        User::PERMISSION_ASSIGN_ROLES,
        User::PERMISSION_MANAGE_SUPERADMINS,
        User::PERMISSION_MANAGE_ROLES,
        User::PERMISSION_MANAGE_SUPERADMIN_ROLE,
        User::PERMISSION_MANAGE_PERMISSIONS,
        User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS,
    ];

    public function index(Request $request): View
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);
        $actor->loadMissing('roleDefinition.permissions');

        return view('admin.roles', [
            'roles' => Role::query()
                ->with('permissions')
                ->withCount('users')
                ->orderBy('is_system', 'desc')
                ->orderBy('name')
                ->get(),
            'permissions' => Permission::query()->orderBy('name')->get(),
            'canManageSuperadminRole' => $actor->role === User::ROLE_SUPERADMIN
                && $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMIN_ROLE),
            'canManageSuperadminPermissions' => $actor->role === User::ROLE_SUPERADMIN
                && $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.roles')->withErrors($validator)->withInput();
        }

        $name = $validator->validated()['name'];
        $key = Str::slug($name);

        if ($key === '' || Role::where('key', $key)->exists()) {
            return redirect()->route('admin.roles')->withErrors([
                'name' => 'This role name cannot be used because its role key already exists.',
            ])->withInput();
        }

        DB::transaction(function () use ($key, $name): void {
            $role = Role::create([
                'key' => $key,
                'name' => $name,
                'is_system' => false,
            ]);
            $dashboardPermission = Permission::query()
                ->where('key', User::PERMISSION_ADMIN_DASHBOARD)
                ->firstOrFail();

            $role->permissions()->attach($dashboardPermission);
        });

        return redirect()
            ->route('admin.roles')
            ->with('status', 'Role created with dashboard access. Assign permissions to enable other sections.');
    }

    public function updateName(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->is_system, 403, 'Built-in role names cannot be changed.');

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.roles')->withErrors($validator)->withInput();
        }

        $role->name = $validator->validated()['name'];
        $role->saveOrFail();

        return redirect()->route('admin.roles')->with('status', 'Role name updated.');
    }

    public function updatePermissions(Request $request, Role $role): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);
        abort_if(
            $role->key === User::ROLE_SUPERADMIN
                && (
                    $actor->role !== User::ROLE_SUPERADMIN
                    || ! $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMIN_ROLE)
                ),
            403,
            'Only a superadmin can manage superadmin permissions.'
        );

        $validator = Validator::make($request->all(), [
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.roles')->withErrors($validator);
        }

        $permissionIds = $validator->validated()['permissions'] ?? [];
        $selectedPermissions = Permission::whereIn('id', $permissionIds)->get();
        $selectedKeys = $selectedPermissions->pluck('key')->all();
        $selectedSuperadminPermission = array_intersect($selectedKeys, self::SUPERADMIN_ONLY_PERMISSIONS) !== [];

        if ($role->key === User::ROLE_NORMAL && $selectedKeys !== []) {
            return redirect()->route('admin.roles')->withErrors([
                'permissions' => 'The normal user role is public-only and cannot receive admin permissions.',
            ]);
        }

        if (
            (
                $actor->role !== User::ROLE_SUPERADMIN
                || ! $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS)
            )
            && $selectedSuperadminPermission
        ) {
            return redirect()->route('admin.roles')->withErrors([
                'permissions' => 'Only a superadmin can assign superadmin-level permissions.',
            ]);
        }

        if ($role->key !== User::ROLE_SUPERADMIN && $selectedSuperadminPermission) {
            return redirect()->route('admin.roles')->withErrors([
                'permissions' => 'Superadmin-only permissions can only be assigned to the superadmin role.',
            ]);
        }

        if ($role->key === User::ROLE_SUPERADMIN) {
            $requiredKeys = collect(self::SUPERADMIN_REQUIRED_PERMISSIONS);

            if ($requiredKeys->diff($selectedKeys)->isNotEmpty()) {
                return redirect()->route('admin.roles')->withErrors([
                    'permissions' => 'The superadmin role must retain its core management permissions.',
                ]);
            }
        }

        if ($role->key === $actor->role) {
            $requiredForActor = collect([
                User::PERMISSION_MANAGE_ROLES,
                User::PERMISSION_MANAGE_PERMISSIONS,
            ])->filter(fn (string $key): bool => $actor->hasPermission($key))->values();

            if ($requiredForActor->diff($selectedKeys)->isNotEmpty()) {
                return redirect()->route('admin.roles')->withErrors([
                    'permissions' => 'Keep your current role-management permissions so you do not lock yourself out.',
                ]);
            }
        }

        if ($role->key !== User::ROLE_NORMAL) {
            $dashboardPermissionId = Permission::query()
                ->where('key', User::PERMISSION_ADMIN_DASHBOARD)
                ->value('id');
            $permissionIds[] = $dashboardPermissionId;
        }

        if (
            $actor->role !== User::ROLE_SUPERADMIN
            || ! $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS)
        ) {
            $protectedIds = $role->permissions()
                ->whereIn('permissions.key', self::SUPERADMIN_ONLY_PERMISSIONS)
                ->pluck('permissions.id')
                ->all();
            $permissionIds = array_values(array_unique(array_merge($permissionIds, $protectedIds)));
        }

        $role->permissions()->sync($permissionIds);

        return redirect()->route('admin.roles')->with('status', 'Role permissions updated.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_if($role->is_system, 403, 'Built-in roles cannot be deleted.');

        if ($role->users()->exists()) {
            return redirect()->route('admin.roles')->withErrors([
                'role' => 'Reassign or deactivate users before deleting this role.',
            ]);
        }

        $role->delete();

        return redirect()->route('admin.roles')->with('status', 'Role deleted.');
    }
}
