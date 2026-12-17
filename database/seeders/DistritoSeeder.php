<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provincia;
use App\Models\Distrito;

class DistritoSeeder extends Seeder
{
    public function run(): void
    {
        $distritosPorProvincia = [
            'Quispicanchi' => [
                'Oropesa',
                'Lucre',
                'Andahuaylillas',
                'Huaro',
                'Urcos',
                'Quiquijana',
                'Cusipata',
                'Ccatca',
                'Ocongate',
                'Carhuayo',
                'Marcapata',
                'Camanti',
            ],

            'Calca' => [
                'San Salvador',
                'Pisac',
                'Calca',
                'Lamay',
                'Coya',
                'Taray',
                'Yanatile',
            ],

            'Paucartambo' => [
                'Caicay',
                'Paucartambo',
                'Challabamba',
                'Colquepata',
                'Huancarani',
                'Kosñipata',
            ],
        ];

        foreach ($distritosPorProvincia as $nombreProvincia => $distritos) {
            $provincia = Provincia::where('nombre', $nombreProvincia)->firstOrFail();

            foreach ($distritos as $nombreDistrito) {
                Distrito::updateOrCreate(
                    [
                        'provincia_id' => $provincia->id,
                        'nombre' => $nombreDistrito,
                    ],
                    [
                        'activo' => true,
                    ]
                );
            }
        }
    }
}
