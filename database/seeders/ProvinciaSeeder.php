<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departamento;
use App\Models\Provincia;

class ProvinciaSeeder extends Seeder
{
    public function run(): void
    {
        $departamento = Departamento::where('codigo', '08')->firstOrFail();

        $provincias = [
            'Acomayo',
            'Anta',
            'Calca',
            'Canas',
            'Canchis',
            'Chumbivilcas',
            'Cusco',
            'Espinar',
            'La Convención',
            'Paruro',
            'Paucartambo',
            'Quispicanchi',
            'Urubamba',
        ];

        foreach ($provincias as $provincia) {
            Provincia::updateOrCreate(
                [
                    'departamento_id' => $departamento->id,
                    'nombre' => $provincia,
                ],
                [
                    'activo' => true,
                ]
            );
        }
    }
}
