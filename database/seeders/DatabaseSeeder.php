<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            //PfpUsersSeeder::class,
            PfpCentrosUniversitariosSeeder::class,
            PfpNivelesAcademicosSeeder::class,
            PfpOrientacionesSeeder::class,
            PfpModalidadesSeeder::class,
            PfpProgramasPosgradosSeeder::class,
            PfpNivelesEstudiosSeeder::class,
            PfpCategoriasMejorasSeeder::class,
            PfpCriteriosSnpSeeder::class,
            PfpTiposBeneficiariosSeeder::class,
            PfpTemasSeeder::class,
            PfpRubrosSeeder::class,
        ]);

        // Crear un usuario de prueba
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
