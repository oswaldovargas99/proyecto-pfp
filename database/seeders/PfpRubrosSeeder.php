<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PfpRubrosSeeder extends Seeder
{
    public function run(): void
    {
        $rubros = [
            ['clave' => '2111', 'nombre' => 'Materiales, útiles y equipos menores de oficina', 'categoria' => '2000 - MATERIALES Y SUMINISTROS'],
            ['clave' => '2211', 'nombre' => 'Materiales y útiles de enseñanza', 'categoria' => '2000 - MATERIALES Y SUMINISTROS'],
            ['clave' => '3612', 'nombre' => 'Pasajes aéreos nacionales e internacionales', 'categoria' => '3000 - SERVICIOS GENERALES'],
            ['clave' => '3711', 'nombre' => 'Viáticos en el país', 'categoria' => '3000 - SERVICIOS GENERALES'],
            ['clave' => '3722', 'nombre' => 'Viáticos en el extranjero', 'categoria' => '3000 - SERVICIOS GENERALES'],
            ['clave' => '3751', 'nombre' => 'Honorarios a profesores nacionales', 'categoria' => '3000 - SERVICIOS GENERALES'],
            ['clave' => '3753', 'nombre' => 'Honorarios a profesores del extranjero', 'categoria' => '3000 - SERVICIOS GENERALES'],
            ['clave' => '3831', 'nombre' => 'Servicios de impresión, encuadernación, digitalización', 'categoria' => '3000 - SERVICIOS GENERALES'],
            ['clave' => '4411', 'nombre' => 'Transferencias a alumnos para actividades académicas', 'categoria' => '4000 - TRANSFERENCIAS Y SUBSIDIOS'],
        ];

        DB::table('pfp_rubros')->insert($rubros);
    }
}

