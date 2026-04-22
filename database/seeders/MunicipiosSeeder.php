<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Municipio;

class MunicipiosSeeder extends Seeder
{
    public function run(): void
    {
        $municipios = [
            ['nombre' => 'Calkiní',           'clave' => 'CAL'],
            ['nombre' => 'Campeche',           'clave' => 'CAM'],
            ['nombre' => 'Carmen',             'clave' => 'CAR'],
            ['nombre' => 'Champotón',          'clave' => 'CHA'],
            ['nombre' => 'Escárcega',          'clave' => 'ESC'],
            ['nombre' => 'Hecelchakán',        'clave' => 'HEC'],
            ['nombre' => 'Hopelchén',          'clave' => 'HOP'],
            ['nombre' => 'Palizada',           'clave' => 'PAL'],
            ['nombre' => 'Tenabo',             'clave' => 'TEN'],
            ['nombre' => 'Calakmul',           'clave' => 'CKM'],
            ['nombre' => 'Candelaria',         'clave' => 'CND'],
        ];

        foreach ($municipios as $municipio) {
            Municipio::firstOrCreate(
                ['clave' => $municipio['clave']],
                [
                    'nombre'                   => $municipio['nombre'],
                    'total_mrvs_esperadas'     => 0,
                    'total_paquetes_esperados' => 0,
                    'fase_actual'              => 'espera',
                    'activo'                   => true,
                ]
            );
        }
    }
}