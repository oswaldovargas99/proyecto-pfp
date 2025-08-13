<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PfpUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Administrador del Sistema',
                'email' => 'admin@pfp.udg.mx',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('admin2025'),
                'tipo_usuario' => 3, // Administrador
                'remember_token' => Str::random(10),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Coordinador de Posgrado',
                'email' => 'coordinador@pfp.udg.mx',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('coord2025'),
                'tipo_usuario' => 2, // Coordinador
                'remember_token' => Str::random(10),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Usuario General',
                'email' => 'usuario@pfp.udg.mx',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('usuario2025'),
                'tipo_usuario' => 1, // Usuario
                'remember_token' => Str::random(10),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ]);
    }
}

