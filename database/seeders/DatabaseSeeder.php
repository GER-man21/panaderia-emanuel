<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Módulo de seguridad
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(RolePermissionSeeder::class);

        // Módulo de clientes
        $this->call(TipoClienteSeeder::class);

        // Módulo de ubicaciones
        $this->call(DepartamentoSeeder::class);
        $this->call(ProvinciaSeeder::class);
        $this->call(DistritoSeeder::class);

        // Módulo de productos
        $this->call(CategoriaSeeder::class);
    }
}
