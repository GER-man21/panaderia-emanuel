<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador: todos los permisos
        $administrador = Role::where('nombre', 'Administrador')->first();

        if ($administrador) {
            $administrador->permissions()->sync(
                Permission::pluck('id')->toArray()
            );
        }

        // Vendedor
        $vendedor = Role::where('nombre', 'Vendedor')->first();

        if ($vendedor) {
            $vendedor->permissions()->sync(
                Permission::whereIn('nombre', [
                    'ver_dashboard',
                    'ver_clientes',
                    'gestionar_clientes',
                    'ver_categorias',
                    'ver_productos',
                    'ver_pedidos',
                    'gestionar_pedidos',
                    'ver_ventas',
                    'gestionar_ventas',
                    'ver_pagos',
                    'gestionar_pagos',
                    'ver_rutas',
                    'ver_caja',
                    'gestionar_caja',
                ])->pluck('id')->toArray()
            );
        }

        // Panadero
        $panadero = Role::where('nombre', 'Panadero')->first();

        if ($panadero) {
            $panadero->permissions()->sync(
                Permission::whereIn('nombre', [
                    'ver_dashboard',
                    'ver_productos',
                    'ver_inventario',
                    'ver_produccion',
                    'gestionar_produccion',
                ])->pluck('id')->toArray()
            );
        }

        // Repartidor
        $repartidor = Role::where('nombre', 'Repartidor')->first();

        if ($repartidor) {
            $repartidor->permissions()->sync(
                Permission::whereIn('nombre', [
                    'ver_dashboard',
                    'ver_rutas',
                    'actualizar_estado_entrega',
                ])->pluck('id')->toArray()
            );
        }

        // Almacenero
        $almacenero = Role::where('nombre', 'Almacenero')->first();

        if ($almacenero) {
            $almacenero->permissions()->sync(
                Permission::whereIn('nombre', [
                    'ver_dashboard',
                    'ver_inventario',
                    'gestionar_inventario',
                    'ver_compras',
                    'gestionar_compras',
                ])->pluck('id')->toArray()
            );
        }
    }
}
