<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PfpCentrosUniversitariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $centros = [
            [
                'nombre_rector' => 'Dr. Héctor Solís Gadea',
                'tipo_centro_universitario' => 'Centro Universitario Temático',
                'centro_universitario' => 'Centro Universitario de Ciencias Sociales y Humanidades',
                'siglas' => 'CUCSH',
                'direccion' => 'Av. Alcalde 998, Guadalajara, Jalisco',
                'telefonos' => '33 3819 3300',
                'sitio_web' => 'https://cucsh.udg.mx',
                'colonia' => 'Miraflores',
                'codigo_postal' => '44260',
                'municipio' => 'Guadalajara',
                'estado' => 'Jalisco',
                'pais' => 'México',
                'vigente' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'nombre_rector' => 'Dra. Ruth Padilla Muñoz',
                'tipo_centro_universitario' => 'Centro Universitario Regional',
                'centro_universitario' => 'Centro Universitario de los Valles',
                'siglas' => 'CUValles',
                'direccion' => 'Carretera Guadalajara-Ameca Km. 45.5, Ameca, Jalisco',
                'telefonos' => '33 3669 1600',
                'sitio_web' => 'https://cuvalles.udg.mx',
                'colonia' => 'San Martín de Hidalgo',
                'codigo_postal' => '46600',
                'municipio' => 'Ameca',
                'estado' => 'Jalisco',
                'pais' => 'México',
                'vigente' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'nombre_rector' => 'Dr. Ricardo Villanueva Lomelí',
                'tipo_centro_universitario' => 'Centro Universitario Temático',
                'centro_universitario' => 'Centro Universitario de Ciencias Económico Administrativas',
                'siglas' => 'CUCEA',
                'direccion' => 'Periférico Norte 799, Zapopan, Jalisco',
                'telefonos' => '33 3770 3300',
                'sitio_web' => 'https://cucea.udg.mx',
                'colonia' => 'Los Belenes',
                'codigo_postal' => '45100',
                'municipio' => 'Zapopan',
                'estado' => 'Jalisco',
                'pais' => 'México',
                'vigente' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('pfp_centros_universitarios')->insert($centros);
    }
}


