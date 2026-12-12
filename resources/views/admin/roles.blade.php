@extends('admin.layout')

@section('title', 'Roles')
@section('description', 'Create roles and assign access permissions.')

@section('page_actions')
    <a class="admin-button" href="#create-role"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add role</a>
@endsection

@section('content')
    @if (session('status'))
        <div class="admin-data-notice admin-data-notice-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="admin-data-notice admin-data-notice-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="admin-panel admin-user-create-panel" id="create-role">
        <div class="admin-panel-heading">
            <div><h2>Create a role</h2><p>New roles start with no permissions.</p></div>
        </div>
        <form class="admin-user-form admin-create-role-form" method="post" action="{{ route('admin.roles.store') }}">
            @csrf
            <label class="admin-user-field">
                <span>Role name</span>
                <input name="name" type="text" value="{{ old('name') }}" maxlength="100" required>
                @error('name')<small class="admin-field-error">{{ $message }}</small>@enderror
            </label>
            <button class="admin-button" type="submit"><i class="bi bi-plus-lg" aria-hidden="true"></i> Create role</button>
        </form>
    </section>

    <section class="admin-role-grid" aria-label="Roles and permissions">
        @foreach ($roles as $role)
            <article class="admin-panel admin-role-card">
                <div class="admin-panel-heading">
                    <div>
                        <h2>{{ $role->name }}</h2>
                        <p><code>{{ $role->key }}</code> · {{ $role->users_count }} assigned user{{ $role->users_count === 1 ? '' : 's' }}</p>
                    </div>
                    <span class="admin-status {{ $role->is_system ? 'status-neutral' : 'status-live' }}">
                        {{ $role->is_system ? 'Built-in' : 'Custom' }}
                    </span>
                </div>

                @if (! $role->is_system)
                    <form class="admin-role-name-form" method="post" action="{{ route('admin.roles.update-name', $role) }}">
                        @csrf
                        @method('PUT')
                        <label class="admin-user-field">
                            <span>Role display name</span>
                            <input name="name" type="text" value="{{ $role->name }}" maxlength="100" required>
                        </label>
                        <button class="admin-button admin-button-light" type="submit">Save name</button>
                    </form>
                @endif

                @if ($role->key === \App\Models\User::ROLE_SUPERADMIN && ! $canManageSuperadminRole)
                    <p class="admin-role-lock-note">Only a superadmin can change this role's permissions.</p>
                @else
                    <form method="post" action="{{ route('admin.roles.update-permissions', $role) }}">
                        @csrf
                        @method('PUT')
                        <h3 class="admin-permission-heading">Assigned permissions</h3>
                        <div class="admin-permission-list">
                            @foreach ($permissions as $permission)
                                @php
                                    $isAssigned = $role->permissions->contains('id', $permission->id);
                                    $isSuperadminOnly = in_array($permission->key, [
                                        \App\Models\User::PERMISSION_MANAGE_SUPERADMINS,
                                        \App\Models\User::PERMISSION_MANAGE_SUPERADMIN_ROLE,
                                        \App\Models\User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS,
                                    ], true);
                                    $isRequired = $role->key === \App\Models\User::ROLE_SUPERADMIN && in_array($permission->key, [
                                        \App\Models\User::PERMISSION_ADMIN_DASHBOARD,
                                        \App\Models\User::PERMISSION_USERS_VIEW,
                                        \App\Models\User::PERMISSION_ASSIGN_ROLES,
                                        \App\Models\User::PERMISSION_MANAGE_SUPERADMINS,
                                        \App\Models\User::PERMISSION_MANAGE_ROLES,
                                        \App\Models\User::PERMISSION_MANAGE_SUPERADMIN_ROLE,
                                        \App\Models\User::PERMISSION_MANAGE_PERMISSIONS,
                                        \App\Models\User::PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS,
                                    ], true);
                                    $isLocked = ($isSuperadminOnly && (
                                        ! $canManageSuperadminPermissions
                                        || $role->key !== \App\Models\User::ROLE_SUPERADMIN
                                    )) || $isRequired;
                                @endphp
                                <label class="admin-permission-option{{ $isLocked ? ' is-locked' : '' }}">
                                    @if ($isRequired)
                                        <input type="hidden" name="permissions[]" value="{{ $permission->id }}">
                                    @endif
                                    <input
                                        type="checkbox"
                                        name="{{ $isRequired || ($isSuperadminOnly && (
                                            ! $canManageSuperadminPermissions
                                            || $role->key !== \App\Models\User::ROLE_SUPERADMIN
                                        )) ? 'locked_permission' : 'permissions[]' }}"
                                        value="{{ $permission->id }}"
                                        @checked($isAssigned)
                                        @disabled($isLocked)>
                                    <span><strong>{{ $permission->name }}</strong><small>{{ $permission->key }}</small></span>
                                    @if ($isSuperadminOnly)
                                        <small class="admin-permission-tag">Superadmin</small>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                        @if ($role->key === \App\Models\User::ROLE_SUPERADMIN)
                            <p class="admin-role-lock-note">Core superadmin permissions stay enabled to protect account recovery and access.</p>
                        @endif
                        <button class="admin-button admin-button-light" type="submit">Save permissions</button>
                    </form>
                @endif

                @if (! $role->is_system)
                    <div class="admin-role-delete">
                        @if ($role->users_count === 0)
                            <form method="post" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button class="admin-button admin-button-danger" type="submit">Delete role</button>
                            </form>
                        @else
                            <p>Reassign or deactivate all assigned users before deleting this role.</p>
                        @endif
                    </div>
                @endif
            </article>
        @endforeach
    </section>
@endsection
