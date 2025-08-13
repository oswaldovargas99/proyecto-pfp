<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PfpOrientacionesSeeder extends Seeder
{
    public function run(): void
    {
        $orientaciones = [
            [
                'id' => 1,
                'orientacion' => 'Investigación',
                'descripcion' => 'El posgrado con orientación a la investigación.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 2,
                'orientacion' => 'Profesionalizante',
                'descripcion' => 'Los posgrados de orientación profesional en los niveles de especialidad o de maestría.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('pfp_orientaciones')->insert($orientaciones);
    }
}
