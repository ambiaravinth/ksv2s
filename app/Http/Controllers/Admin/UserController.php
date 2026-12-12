<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);
        $actor->loadMissing('roleDefinition.permissions');

        return view('admin.users', [
            'users' => User::query()->with('roleDefinition')->latest()->paginate(20),
            'normalUserCount' => User::where('role', User::ROLE_NORMAL)->count(),
            'adminCount' => User::where('role', User::ROLE_ADMIN)->count(),
            'superadminCount' => User::where('role', User::ROLE_SUPERADMIN)->count(),
            'assignableRoles' => $actor->assignableRoles(),
            'canManageSuperadmins' => $actor->role === User::ROLE_SUPERADMIN
                && $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMINS),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in($actor->assignableRoles()->pluck('key')->all())],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.users')
                ->withErrors($validator)
                ->withInput($request->only('name', 'email', 'role'));
        }

        $data = $validator->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => true,
        ]);
        $user->sendEmailVerificationNotification();

        return redirect()
            ->route('admin.users')
            ->with('status', 'User created. A verification email has been sent.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);
        $this->ensureCanManageTarget($actor, $user, User::PERMISSION_EDIT_USERS);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.users')
                ->withErrors($validator);
        }

        $data = $validator->validated();
        $emailChanged = $user->email !== $data['email'];
        $user->name = $data['name'];
        $user->email = $data['email'];

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->saveOrFail();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return redirect()->route('admin.users')->with('status', 'User details updated.');
    }

    public function assignRole(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);
        $this->ensureCanManageTarget($actor, $user, User::PERMISSION_ASSIGN_ROLES);
        abort_if($actor->is($user), 403, 'You cannot change your own role.');

        $validator = Validator::make($request->all(), [
            'role' => ['required', Rule::in($actor->assignableRoles()->pluck('key')->all())],
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.users')->withErrors($validator);
        }

        $role = $validator->validated()['role'];
        if (
            $user->role === User::ROLE_SUPERADMIN
            && $user->is_active
            && $role !== User::ROLE_SUPERADMIN
            && $this->activeSuperadminCount() <= 1
        ) {
            return redirect()->route('admin.users')->withErrors([
                'role' => 'The last active superadmin cannot be demoted.',
            ]);
        }

        $user->forceFill(['role' => $role])->saveOrFail();

        return redirect()->route('admin.users')->with('status', 'User role updated.');
    }

    public function deactivate(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);
        $this->ensureCanManageTarget($actor, $user, User::PERMISSION_DEACTIVATE_USERS);
        abort_if($actor->is($user), 403, 'You cannot deactivate your own account.');

        if (
            $user->role === User::ROLE_SUPERADMIN
            && $user->is_active
            && $this->activeSuperadminCount() <= 1
        ) {
            return redirect()->route('admin.users')->withErrors([
                'user' => 'The last active superadmin cannot be deactivated.',
            ]);
        }

        $user->forceFill(['is_active' => false])->saveOrFail();

        return redirect()->route('admin.users')->with('status', 'User account deactivated.');
    }

    public function activate(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);
        $this->ensureCanManageTarget($actor, $user, User::PERMISSION_ACTIVATE_USERS);

        $user->forceFill(['is_active' => true])->saveOrFail();

        return redirect()->route('admin.users')->with('status', 'User account reactivated.');
    }

    private function ensureCanManageTarget(User $actor, User $target, string $permission): void
    {
        abort_unless($actor->hasPermission($permission), 403);
        abort_if(
            $target->role === User::ROLE_SUPERADMIN
                && (
                    $actor->role !== User::ROLE_SUPERADMIN
                    || ! $actor->hasPermission(User::PERMISSION_MANAGE_SUPERADMINS)
                ),
            403,
            'Only a superadmin can manage superadmin accounts.'
        );
    }

    private function activeSuperadminCount(): int
    {
        return User::query()
            ->where('role', User::ROLE_SUPERADMIN)
            ->where('is_active', true)
            ->count();
    }
}
