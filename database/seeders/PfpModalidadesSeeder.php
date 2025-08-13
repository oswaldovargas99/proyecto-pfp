<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PfpModalidadesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pfp_modalidades')->insert([
            [
                'id' => 1,
                'modalidad' => 'Escolarizada',
                'descripcion' => 'Modalidad presencial con asistencia regular a clases.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'modalidad' => 'No Escolarizada',
                'descripcion' => 'Modalidad sin asistencia regular, basada en el autoaprendizaje.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'modalidad' => 'Semiescolarizada',
                'descripcion' => 'Modalidad con combinación de actividades presenciales y no presenciales.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'modalidad' => 'Mixta',
                'descripcion' => 'Combina clases presenciales y a distancia.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'modalidad' => 'Escolarizada y Mixta',
                'descripcion' => 'Integra clases presenciales regulares y componentes mixtos.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'modalidad' => 'A distancia',
                'descripcion' => 'Modalidad totalmente en línea, sin clases presenciales.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'modalidad' => 'Escolarizada y A Distancia',
                'descripcion' => 'Mezcla entre asistencia presencial y actividades en línea.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'modalidad' => 'Mixta (Tutorial y A Distancia)',
                'descripcion' => 'Modalidad que incluye tutorías personalizadas y actividades a distancia.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}


