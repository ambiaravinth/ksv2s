<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->string('name', 100);
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('key', 120)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
        });

        $timestamp = now();
        $roles = [
            ['key' => 'superadmin', 'name' => 'Superadmin', 'is_system' => true],
            ['key' => 'admin', 'name' => 'Admin', 'is_system' => true],
            ['key' => 'normal', 'name' => 'Normal user', 'is_system' => true],
        ];

        foreach ($roles as &$role) {
            $role['created_at'] = $timestamp;
            $role['updated_at'] = $timestamp;
        }
        unset($role);
        DB::table('roles')->insert($roles);

        $permissions = [
            ['key' => 'admin.dashboard', 'name' => 'View admin dashboard'],
            ['key' => 'users.view', 'name' => 'View users'],
            ['key' => 'users.create', 'name' => 'Create users'],
            ['key' => 'users.edit', 'name' => 'Edit users'],
            ['key' => 'users.deactivate', 'name' => 'Deactivate users'],
            ['key' => 'users.activate', 'name' => 'Restore users'],
            ['key' => 'users.assign-role', 'name' => 'Assign roles'],
            ['key' => 'users.manage-superadmin', 'name' => 'Manage superadmin accounts'],
            ['key' => 'roles.manage', 'name' => 'Manage roles'],
            ['key' => 'roles.manage-superadmin', 'name' => 'Manage superadmin role'],
            ['key' => 'permissions.manage', 'name' => 'Manage permissions'],
            ['key' => 'permissions.manage-superadmin', 'name' => 'Manage superadmin permissions'],
            ['key' => 'products.manage', 'name' => 'Manage products'],
            ['key' => 'orders.manage', 'name' => 'Manage orders'],
            ['key' => 'stocks.manage', 'name' => 'Manage stock'],
            ['key' => 'website.manage', 'name' => 'Manage website'],
        ];

        foreach ($permissions as &$permission) {
            $permission['description'] = null;
            $permission['is_system'] = true;
            $permission['created_at'] = $timestamp;
            $permission['updated_at'] = $timestamp;
        }
        unset($permission);
        DB::table('permissions')->insert($permissions);

        $roleIds = DB::table('roles')->pluck('id', 'key');
        $permissionIds = DB::table('permissions')->pluck('id', 'key');
        $adminOnlyPermissions = [
            'users.manage-superadmin',
            'roles.manage-superadmin',
            'permissions.manage-superadmin',
        ];
        $pivotRows = [];

        foreach ($permissionIds as $key => $permissionId) {
            $pivotRows[] = [
                'role_id' => $roleIds['superadmin'],
                'permission_id' => $permissionId,
            ];

            if (! in_array($key, $adminOnlyPermissions, true)) {
                $pivotRows[] = [
                    'role_id' => $roleIds['admin'],
                    'permission_id' => $permissionId,
                ];
            }
        }

        DB::table('permission_role')->insert($pivotRows);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
