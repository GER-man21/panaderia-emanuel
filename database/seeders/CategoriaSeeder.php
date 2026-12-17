<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Panes',
                'descripcion' => 'Panes de diferentes variedades.',
            ],
            [
                'nombre' => 'Bizcochos',
                'descripcion' => 'Bizcochos y productos horneados.',
            ],
            [
                'nombre' => 'Pasteles',
                'descripcion' => 'Pasteles y productos especiales.',
            ],
            [
                'nombre' => 'Otros',
                'descripcion' => 'Otros productos de la panadería.',
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(
                ['nombre' => $categoria['nombre']],
                [
                    'descripcion' => $categoria['descripcion'],
                    'activo' => true,
                ]
            );
        }
    }
}
