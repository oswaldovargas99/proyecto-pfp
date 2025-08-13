<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PfpProgramasPosgradosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pfp_programas_posgrados')->insert([
            [
                'clave_posgrado' => 'PFP-001',
                'nombre_posgrado' => 'Maestría en Ciencias de la Educación',
                'coordinador_posgrado' => 'Dra. Laura Méndez Pérez',
                'genero' => 'F',
                'nivel_academico' => 1, // FK ejemplo
                'centro_universitario' => 1, // FK ejemplo
                'estatus' => 'Activo',
                'anio' => 2025,
                'convocatoria' => 1, // FK ejemplo
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'clave_posgrado' => 'PFP-002',
                'nombre_posgrado' => 'Doctorado en Biotecnología',
                'coordinador_posgrado' => 'Dr. Jorge Gutiérrez López',
                'genero' => 'M',
                'nivel_academico' => 3,
                'centro_universitario' => 2,
                'estatus' => 'Activo',
                'anio' => 2024,
                'convocatoria' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
