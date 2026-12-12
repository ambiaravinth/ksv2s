@extends('admin.layout')

@section('title', 'Users management')
@section('description', 'Create accounts, update access, and deactivate users.')

@section('page_actions')
    @if (auth()->user()->hasPermission(\App\Models\User::PERMISSION_CREATE_USERS))
        <a class="admin-button" href="#add-user"><i class="bi bi-person-plus" aria-hidden="true"></i> Add user</a>
    @endif
@endsection

@section('content')
    @if (session('status'))
        <div class="admin-data-notice admin-data-notice-success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="admin-data-notice admin-data-notice-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="admin-stat-row">
        <article class="admin-stat-card"><span class="admin-stat-icon metric-green"><i class="bi bi-people" aria-hidden="true"></i></span><span><small>Normal users</small><strong>{{ $normalUserCount }}</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-spice"><i class="bi bi-shield-lock" aria-hidden="true"></i></span><span><small>Admins</small><strong>{{ $adminCount }}</strong></span></article>
        <article class="admin-stat-card"><span class="admin-stat-icon metric-gold"><i class="bi bi-shield-check" aria-hidden="true"></i></span><span><small>Superadmins</small><strong>{{ $superadminCount }}</strong></span></article>
    </div>

    @if (auth()->user()->hasPermission(\App\Models\User::PERMISSION_CREATE_USERS))
        <section class="admin-panel admin-user-create-panel" id="add-user">
            <div class="admin-panel-heading">
                <div><h2>Add a user</h2><p>New accounts receive an email verification link.</p></div>
            </div>

            <form class="admin-user-form" method="post" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="admin-user-form-grid">
                    <label class="admin-user-field">
                        <span>Name</span>
                        <input name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>
                        @error('name')<small class="admin-field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="admin-user-field">
                        <span>Email address</span>
                        <input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email')<small class="admin-field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="admin-user-field">
                        <span>Password</span>
                        <input name="password" type="password" autocomplete="new-password" required>
                        @error('password')<small class="admin-field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="admin-user-field">
                        <span>Confirm password</span>
                        <input name="password_confirmation" type="password" autocomplete="new-password" required>
                    </label>
                    <label class="admin-user-field">
                        <span>Role</span>
                        <select name="role" required>
                            @foreach ($assignableRoles as $role)
                                <option value="{{ $role->key }}" @selected(old('role', 'normal') === $role->key)>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')<small class="admin-field-error">{{ $message }}</small>@enderror
                    </label>
                </div>
                <button class="admin-button" type="submit"><i class="bi bi-person-plus" aria-hidden="true"></i> Create account</button>
            </form>
        </section>
    @endif

    <section class="admin-panel admin-table-panel">
        <div class="admin-panel-heading">
            <div><h2>All users</h2><p>Account roles and verification status.</p></div>
            <span class="admin-status status-neutral">{{ $users->total() }} accounts</span>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table admin-users-table">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Email status</th><th>Manage</th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        @php
                            $canManageTarget = $user->role !== \App\Models\User::ROLE_SUPERADMIN || $canManageSuperadmins;
                            $isSelf = auth()->id() === $user->id;
                        @endphp
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->roleLabel() }}</td>
                            <td>
                                @if ($user->is_active)
                                    <span class="admin-status status-live">Active</span>
                                @else
                                    <span class="admin-status status-low">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->hasVerifiedEmail())
                                    <span class="admin-status status-live">Verified</span>
                                @else
                                    <span class="admin-status status-waiting">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if ($canManageTarget)
                                    <details class="admin-user-actions">
                                        <summary>Manage</summary>
                                        <div class="admin-user-action-panel">
                                            @if (auth()->user()->hasPermission(\App\Models\User::PERMISSION_EDIT_USERS))
                                                <form class="admin-user-inline-form" method="post" action="{{ route('admin.users.update', $user) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <strong>Edit details</strong>
                                                    <label class="admin-user-field"><span>Name</span><input name="name" type="text" value="{{ $user->name }}" required></label>
                                                    <label class="admin-user-field"><span>Email</span><input name="email" type="email" value="{{ $user->email }}" required></label>
                                                    <label class="admin-user-field"><span>New password (optional)</span><input name="password" type="password" autocomplete="new-password"></label>
                                                    <label class="admin-user-field"><span>Confirm new password</span><input name="password_confirmation" type="password" autocomplete="new-password"></label>
                                                    <button class="admin-button admin-button-light" type="submit">Save user</button>
                                                </form>
                                            @endif

                                            @if (auth()->user()->hasPermission(\App\Models\User::PERMISSION_ASSIGN_ROLES) && ! $isSelf)
                                                <form class="admin-user-inline-form" method="post" action="{{ route('admin.users.assign-role', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <strong>Assign role</strong>
                                                    <label class="admin-user-field">
                                                        <span>Role</span>
                                                        <select name="role" required>
                                                            @foreach ($assignableRoles as $role)
                                                                <option value="{{ $role->key }}" @selected($user->role === $role->key)>{{ $role->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </label>
                                                    <button class="admin-button admin-button-light" type="submit">Save role</button>
                                                </form>
                                            @endif

                                            @if (! $isSelf && $user->is_active && auth()->user()->hasPermission(\App\Models\User::PERMISSION_DEACTIVATE_USERS))
                                                <form method="post" action="{{ route('admin.users.deactivate', $user) }}" onsubmit="return confirm('Deactivate this account? The user can be reactivated later.')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="admin-button admin-button-danger" type="submit">Deactivate account</button>
                                                </form>
                                            @elseif (! $isSelf && ! $user->is_active && auth()->user()->hasPermission(\App\Models\User::PERMISSION_ACTIVATE_USERS))
                                                <form method="post" action="{{ route('admin.users.activate', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="admin-button admin-button-light" type="submit">Reactivate account</button>
                                                </form>
                                            @endif
                                        </div>
                                    </details>
                                @elseif ($user->role === \App\Models\User::ROLE_SUPERADMIN)
                                    <span class="admin-status status-neutral">Superadmin only</span>
                                @else
                                    <span class="admin-status status-neutral">Your account</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="admin-empty-cell" colspan="6">No users have registered yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </section>
@endsection
