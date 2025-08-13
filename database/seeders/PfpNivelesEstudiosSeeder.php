<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PfpNivelesEstudiosSeeder extends Seeder
{
    public function run(): void
    {
        $niveles = [
            [
                'id' => 1,
                'nivel_estudios' => 'Licenciatura',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 2,
                'nivel_estudios' => 'Maestría',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 3,
                'nivel_estudios' => 'Especialidad',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 4,
                'nivel_estudios' => 'Doctorado',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('pfp_niveles_estudios')->insert($niveles);
    }
}



