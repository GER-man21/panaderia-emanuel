<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('permissions')->updateOrInsert(
            ['nombre' => 'actualizar_estado_entrega'],
            [
                'modulo' => 'Distribucion',
                'descripcion' => 'Actualizar el estado de las entregas asignadas',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $roleId = DB::table('roles')->where('nombre', 'Repartidor')->value('id');
        $statusPermissionId = DB::table('permissions')
            ->where('nombre', 'actualizar_estado_entrega')
            ->value('id');
        $managePermissionId = DB::table('permissions')
            ->where('nombre', 'gestionar_rutas')
            ->value('id');
        $viewPermissionId = DB::table('permissions')
            ->where('nombre', 'ver_rutas')
            ->value('id');

        if ($roleId) {
            if ($statusPermissionId) {
                DB::table('permission_role')->updateOrInsert(
                    ['role_id' => $roleId, 'permission_id' => $statusPermissionId],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }

            if ($managePermissionId) {
                DB::table('permission_role')
                    ->where('role_id', $roleId)
                    ->where('permission_id', $managePermissionId)
                    ->delete();
            }

            if ($viewPermissionId) {
                DB::table('permission_role')->updateOrInsert(
                    ['role_id' => $roleId, 'permission_id' => $viewPermissionId],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }

    public function down(): void
    {
        $roleId = DB::table('roles')->where('nombre', 'Repartidor')->value('id');
        $statusPermissionId = DB::table('permissions')
            ->where('nombre', 'actualizar_estado_entrega')
            ->value('id');
        $managePermissionId = DB::table('permissions')
            ->where('nombre', 'gestionar_rutas')
            ->value('id');

        if ($roleId && $statusPermissionId) {
            DB::table('permission_role')
                ->where('role_id', $roleId)
                ->where('permission_id', $statusPermissionId)
                ->delete();
        }

        if ($roleId && $managePermissionId) {
            DB::table('permission_role')->updateOrInsert(
                ['role_id' => $roleId, 'permission_id' => $managePermissionId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        DB::table('permissions')
            ->where('nombre', 'actualizar_estado_entrega')
            ->delete();
    }
};
