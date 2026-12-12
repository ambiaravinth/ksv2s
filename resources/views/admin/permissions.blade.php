@extends('admin.layout')

@section('title', 'Permissions')
@section('description', 'Create permission keys and control which roles receive them.')

@section('content')
    @if (session('status'))
        <div class="admin-data-notice admin-data-notice-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="admin-data-notice admin-data-notice-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="admin-panel admin-user-create-panel">
        <div class="admin-panel-heading">
            <div><h2>Create a permission</h2><p>Permission keys use lowercase letters, numbers, dots, underscores, and hyphens.</p></div>
        </div>
        <form class="admin-user-form admin-permission-create-form" method="post" action="{{ route('admin.permissions.store') }}">
            @csrf
            <div class="admin-user-form-grid">
                <label class="admin-user-field">
                    <span>Permission key</span>
                    <input name="key" type="text" value="{{ old('key') }}" placeholder="reports.export" maxlength="120" required>
                    @error('key')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field">
                    <span>Display name</span>
                    <input name="name" type="text" value="{{ old('name') }}" maxlength="120" required>
                    @error('name')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-user-field admin-permission-description">
                    <span>Description</span>
                    <input name="description" type="text" value="{{ old('description') }}" maxlength="1000">
                    @error('description')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
            </div>
            <p class="admin-role-lock-note">A custom permission is effective only for features or routes that check its key.</p>
            <button class="admin-button" type="submit"><i class="bi bi-key" aria-hidden="true"></i> Create permission</button>
        </form>
    </section>

    <section class="admin-role-grid" aria-label="Permission catalog">
        @foreach ($permissions as $permission)
            <article class="admin-panel admin-permission-card">
                <div class="admin-panel-heading">
                    <div>
                        <h2>{{ $permission->name }}</h2>
                        <p><code>{{ $permission->key }}</code> · {{ $permission->roles_count }} assigned role{{ $permission->roles_count === 1 ? '' : 's' }}</p>
                    </div>
                    <span class="admin-status {{ $permission->is_system ? 'status-neutral' : 'status-live' }}">
                        {{ $permission->is_system ? 'Built-in' : 'Custom' }}
                    </span>
                </div>

                @if ($permission->is_system)
                    @if ($permission->description)
                        <p class="admin-role-lock-note">{{ $permission->description }}</p>
                    @else
                        <p class="admin-role-lock-note">Built-in permissions are protected. Assign or remove them from the Roles page.</p>
                    @endif
                @elseif ($permission->roles->contains('key', \App\Models\User::ROLE_SUPERADMIN) && ! $canManageSuperadminPermissions)
                    <p class="admin-role-lock-note">Only a superadmin can edit or delete permissions assigned to the superadmin role.</p>
                @else
                    <form class="admin-user-inline-form" method="post" action="{{ route('admin.permissions.update', $permission) }}">
                        @csrf
                        @method('PUT')
                        <label class="admin-user-field">
                            <span>Display name</span>
                            <input name="name" type="text" value="{{ $permission->name }}" maxlength="120" required>
                        </label>
                        <label class="admin-user-field">
                            <span>Description</span>
                            <input name="description" type="text" value="{{ $permission->description }}" maxlength="1000">
                        </label>
                        <button class="admin-button admin-button-light" type="submit">Save details</button>
                    </form>
                    <form class="admin-permission-delete" method="post" action="{{ route('admin.permissions.destroy', $permission) }}" onsubmit="return confirm('Delete this permission and remove it from every role?')">
                        @csrf
                        @method('DELETE')
                        <button class="admin-button admin-button-danger" type="submit">Delete permission</button>
                    </form>
                @endif
            </article>
        @endforeach
    </section>
@endsection
