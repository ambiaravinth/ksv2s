<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);
        $actor->loadMissing('roleDefinition.permissions');

        return view('admin.permissions', [
            'permissions' => Permission::query()
                ->with('roles')
                ->withCount('roles')
                ->orderBy('is_system', 'desc')
                ->orderBy('name')
                ->get(),
            'canManageSuperadminPermissions' => $actor->role === User::ROLE_SUPERADMIN
                && $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'key' => ['required', 'string', 'max:120', 'regex:/^[a-z][a-z0-9._-]*$/', 'unique:permissions,key'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.permissions')->withErrors($validator)->withInput();
        }

        Permission::create($validator->validated() + ['is_system' => false]);

        return redirect()->route('admin.permissions')->with('status', 'Permission created. Assign it to a role to make it available.');
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        abort_if($permission->is_system, 403, 'Built-in permissions cannot be edited.');
        $this->ensureCanManageSuperadminPermission($request, $permission);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.permissions')->withErrors($validator)->withInput();
        }

        $permission->fill($validator->validated())->saveOrFail();

        return redirect()->route('admin.permissions')->with('status', 'Permission details updated.');
    }

    public function destroy(Request $request, Permission $permission): RedirectResponse
    {
        abort_if($permission->is_system, 403, 'Built-in permissions cannot be deleted.');
        $this->ensureCanManageSuperadminPermission($request, $permission);

        $permission->delete();

        return redirect()->route('admin.permissions')->with('status', 'Permission deleted and removed from all roles.');
    }

    private function ensureCanManageSuperadminPermission(Request $request, Permission $permission): void
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);

        if (
            $permission->roles()->where('roles.key', User::ROLE_SUPERADMIN)->exists()
            && (
                $actor->role !== User::ROLE_SUPERADMIN
                || ! $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS)
            )
        ) {
            abort(403, 'Only a superadmin can manage permissions assigned to the superadmin role.');
        }
    }
}
