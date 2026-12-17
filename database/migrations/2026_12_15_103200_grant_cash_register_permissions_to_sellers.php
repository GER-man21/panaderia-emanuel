<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $roleId = DB::table('roles')->where('nombre', 'Vendedor')->value('id');
        $permissionIds = DB::table('permissions')
            ->whereIn('nombre', ['ver_caja', 'gestionar_caja'])
            ->pluck('id');

        if ($roleId) {
            foreach ($permissionIds as $permissionId) {
                DB::table('permission_role')->updateOrInsert(
                    [
                        'role_id' => $roleId,
                        'permission_id' => $permissionId,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        $roleId = DB::table('roles')->where('nombre', 'Vendedor')->value('id');
        $permissionIds = DB::table('permissions')
            ->whereIn('nombre', ['ver_caja', 'gestionar_caja'])
            ->pluck('id');

        if ($roleId && $permissionIds->isNotEmpty()) {
            DB::table('permission_role')
                ->where('role_id', $roleId)
                ->whereIn('permission_id', $permissionIds)
                ->delete();
        }
    }
};
