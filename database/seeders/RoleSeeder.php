<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nombre' => 'Administrador',
                'descripcion' => 'Acceso completo al sistema.',
                'activo' => true,
            ],
            [
                'nombre' => 'Vendedor',
                'descripcion' => 'Gestiona clientes, pedidos, ventas y pagos.',
                'activo' => true,
            ],
            [
                'nombre' => 'Panadero',
                'descripcion' => 'Gestiona producción, recetas e inventario relacionado.',
                'activo' => true,
            ],
            [
                'nombre' => 'Repartidor',
                'descripcion' => 'Gestiona rutas, salidas y entregas.',
                'activo' => true,
            ],
            [
                'nombre' => 'Almacenero',
                'descripcion' => 'Gestiona existencias, compras y proveedores.',
                'activo' => true,
            ],
        ];

        foreach ($roles as $rol) {
            Role::updateOrCreate(
                ['nombre' => $rol['nombre']],
                $rol
            );
        }
    }
}
