<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoCliente;

class TipoClienteSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            [
                'nombre' => 'Fijo',
                'descripcion' => 'Cliente que compra regularmente en la panadería.',
                'activo' => true,
            ],
            [
                'nombre' => 'Mayorista',
                'descripcion' => 'Cliente que realiza pedidos en grandes cantidades.',
                'activo' => true,
            ],
            [
                'nombre' => 'Particular',
                'descripcion' => 'Cliente que realiza compras ocasionales.',
                'activo' => true,
            ],
        ];

        foreach ($tipos as $tipo) {
            TipoCliente::updateOrCreate(
                ['nombre' => $tipo['nombre']],
                $tipo
            );
        }
    }
}
