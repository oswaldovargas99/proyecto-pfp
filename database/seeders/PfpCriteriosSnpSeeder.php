<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PfpCriteriosSnpSeeder extends Seeder
{
    public function run(): void
    {
        $criterios = [
            ['criterio' => '(Cl) Compromiso Institucional'],
            ['criterio' => '(CI) Sistema de Aseguramiento de la Calidad'],
            ['criterio' => '(EPA) Plan de Estudios'],
            ['criterio' => '(EPA) Proceso de Enseñanza-Aprendizaje'],
            ['criterio' => '(EPA) Núcleo Académico Básico'],
            ['criterio' => '(EPA) Líneas de Generación y Aplicación del Conocimiento'],
            ['criterio' => '(E) Ingreso de Estudiantes'],
            ['criterio' => '(E) Seguimiento de la Trayectoria Académica de los Estudiantes'],
            ['criterio' => '(E) Movilidad de Estudiantes'],
            ['criterio' => '(E) Dedicación de los Estudiantes al Programa'],
            ['criterio' => '(IP) Espacios, Laboratorios, Talleres y Equipamiento'],
            ['criterio' => '(IP) Biblioteca y Tecnologías de Información y Comunicación'],
            ['criterio' => '(RV) Trascendencia, Cobertura y Evolución'],
            ['criterio' => '(RV) Efectividad del Posgrado'],
            ['criterio' => '(RV) Contribución al Conocimiento'],
            ['criterio' => '(RV) Vinculación'],
            ['criterio' => '(RV) Financiamiento'],
            ['criterio' => 'Otro'],
        ];

        foreach ($criterios as &$criterio) {
            $criterio['created_at'] = Carbon::now();
            $criterio['updated_at'] = Carbon::now();
        }

        DB::table('pfp_criterios_snp')->insert($criterios);
    }
}
