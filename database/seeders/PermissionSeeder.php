<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            // Panel principal
            ['nombre' => 'ver_dashboard', 'modulo' => 'Dashboard', 'descripcion' => 'Ver panel principal'],

            // Seguridad
            ['nombre' => 'ver_usuarios', 'modulo' => 'Seguridad', 'descripcion' => 'Ver usuarios'],
            ['nombre' => 'gestionar_usuarios', 'modulo' => 'Seguridad', 'descripcion' => 'Crear, editar y desactivar usuarios'],
            ['nombre' => 'gestionar_roles', 'modulo' => 'Seguridad', 'descripcion' => 'Gestionar roles y permisos'],

            // Clientes
            ['nombre' => 'ver_clientes', 'modulo' => 'Clientes', 'descripcion' => 'Ver clientes'],
            ['nombre' => 'gestionar_clientes', 'modulo' => 'Clientes', 'descripcion' => 'Gestionar clientes'],

            // Productos y categorías
            ['nombre' => 'ver_categorias', 'modulo' => 'Productos', 'descripcion' => 'Ver categorías de productos'],
            ['nombre' => 'gestionar_categorias', 'modulo' => 'Productos', 'descripcion' => 'Crear, editar y desactivar categorías'],
            ['nombre' => 'ver_productos', 'modulo' => 'Productos', 'descripcion' => 'Ver productos'],
            ['nombre' => 'gestionar_productos', 'modulo' => 'Productos', 'descripcion' => 'Gestionar productos y presentaciones'],

            // Inventario
            ['nombre' => 'ver_inventario', 'modulo' => 'Inventario', 'descripcion' => 'Consultar inventario'],
            ['nombre' => 'gestionar_inventario', 'modulo' => 'Inventario', 'descripcion' => 'Gestionar movimientos de inventario'],

            // Pedidos y producción
            ['nombre' => 'ver_pedidos', 'modulo' => 'Pedidos', 'descripcion' => 'Ver pedidos'],
            ['nombre' => 'gestionar_pedidos', 'modulo' => 'Pedidos', 'descripcion' => 'Gestionar pedidos'],
            ['nombre' => 'ver_produccion', 'modulo' => 'Produccion', 'descripcion' => 'Ver órdenes de producción'],
            ['nombre' => 'gestionar_produccion', 'modulo' => 'Produccion', 'descripcion' => 'Gestionar producción y recetas'],

            // Ventas y pagos
            ['nombre' => 'ver_ventas', 'modulo' => 'Ventas', 'descripcion' => 'Ver ventas'],
            ['nombre' => 'gestionar_ventas', 'modulo' => 'Ventas', 'descripcion' => 'Registrar y gestionar ventas'],
            ['nombre' => 'ver_pagos', 'modulo' => 'Pagos', 'descripcion' => 'Ver pagos'],
            ['nombre' => 'gestionar_pagos', 'modulo' => 'Pagos', 'descripcion' => 'Registrar y verificar pagos'],

            // Compras y proveedores
            ['nombre' => 'ver_compras', 'modulo' => 'Compras', 'descripcion' => 'Ver compras'],
            ['nombre' => 'gestionar_compras', 'modulo' => 'Compras', 'descripcion' => 'Gestionar compras y proveedores'],

            // Distribución
            ['nombre' => 'ver_rutas', 'modulo' => 'Distribucion', 'descripcion' => 'Consultar rutas y entregas'],
            ['nombre' => 'gestionar_rutas', 'modulo' => 'Distribucion', 'descripcion' => 'Gestionar repartos y entregas'],
            ['nombre' => 'actualizar_estado_entrega', 'modulo' => 'Distribucion', 'descripcion' => 'Actualizar el estado de las entregas asignadas'],

            // Caja y reportes
            ['nombre' => 'ver_caja', 'modulo' => 'Caja', 'descripcion' => 'Consultar caja'],
            ['nombre' => 'gestionar_caja', 'modulo' => 'Caja', 'descripcion' => 'Gestionar ingresos y egresos'],
            ['nombre' => 'ver_reportes', 'modulo' => 'Reportes', 'descripcion' => 'Consultar reportes'],
            ['nombre' => 'ver_auditoria', 'modulo' => 'Auditoria', 'descripcion' => 'Consultar historial de operaciones'],
        ];

        foreach ($permisos as $permiso) {
            Permission::updateOrCreate(
                ['nombre' => $permiso['nombre']],
                $permiso
            );
        }
    }
}
