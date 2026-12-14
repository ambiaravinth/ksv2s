<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $dashboardPermissionId = DB::table('permissions')
            ->where('key', 'admin.dashboard')
            ->value('id');

        if ($dashboardPermissionId === null) {
            return;
        }

        $roleIds = DB::table('roles')
            ->where('key', '!=', 'normal')
            ->pluck('id');

        foreach ($roleIds as $roleId) {
            DB::table('permission_role')->insertOrIgnore([
                'role_id' => $roleId,
                'permission_id' => $dashboardPermissionId,
            ]);
        }
    }

    public function down(): void
    {
        $dashboardPermissionId = DB::table('permissions')
            ->where('key', 'admin.dashboard')
            ->value('id');

        if ($dashboardPermissionId === null) {
            return;
        }

        DB::table('permission_role')
            ->whereIn('role_id', DB::table('roles')->where('is_system', false)->select('id'))
            ->where('permission_id', $dashboardPermissionId)
            ->delete();
    }
};
