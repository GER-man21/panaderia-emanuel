<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departamento;

class DepartamentoSeeder extends Seeder
{
    public function run(): void
    {
        Departamento::updateOrCreate(
            ['codigo' => '08'],
            [
                'nombre' => 'Cusco',
                'activo' => true,
            ]
        );
    }
}
