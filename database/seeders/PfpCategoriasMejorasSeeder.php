<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PfpCategoriasMejorasSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'id' => 1,
                'categoria' => 'Compromiso Institucional (CI)',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 2,
                'categoria' => 'Estructura y Personal Académico (EPA)',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 3,
                'categoria' => 'Estudiantes (E)',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 4,
                'categoria' => 'Infraestructura del Programa (IP)',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 5,
                'categoria' => 'Resultados y Vinculación (RV)',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('pfp_categorias_mejoras')->insert($categorias);
    }
}
