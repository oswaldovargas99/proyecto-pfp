<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pfp_datos_generales', function (Blueprint $table) {
            $table->id();

            // Clave foránea al usuario
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Datos del Posgrado
            $table->foreignId('centro_universitario')->constrained('pfp_centros_universitarios')->onDelete('restrict');
            $table->foreignId('nombre_posgrado')->constrained('pfp_programas_posgrados')->onDelete('restrict');
            $table->foreignId('nivel_academico')->constrained('pfp_niveles_academicos')->onDelete('restrict');
            $table->foreignId('orientacion')->constrained('pfp_orientaciones')->onDelete('restrict');
            $table->foreignId('modalidad')->constrained('pfp_modalidades')->onDelete('restrict');

            // Datos del Coordinador
            $table->string('codigo');
            $table->string('clave_snp');
            $table->string('nombre_coordinador');
            $table->string('correo_institucional');
            $table->string('correo_alternativo')->nullable();
            $table->string('telefono');
            $table->string('extension')->nullable();
            $table->string('celular');
            $table->foreignId('nivel_estudio')->constrained('pfp_niveles_estudios')->onDelete('restrict');

            // Datos del Asistente
            $table->string('nombre_asistente')->nullable();
            $table->string('correo_asistente')->nullable();
            $table->string('telefono_asistente')->nullable();
            $table->string('extension_asistente')->nullable();
            $table->string('celular_asistente')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pfp_datos_generales');
    }
};
