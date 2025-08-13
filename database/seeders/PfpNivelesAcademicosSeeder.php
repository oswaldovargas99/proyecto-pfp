<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PfpNivelesAcademicosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pfp_niveles_academicos')->insert([
            [
                'id' => 1,
                'nivel_academico' => 'Maestría',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 2,
                'nivel_academico' => 'Especialidad',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 3,
                'nivel_academico' => 'Doctorado',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ]);
    }
}

