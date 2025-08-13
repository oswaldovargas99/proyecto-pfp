<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pfp_programas_posgrados', function (Blueprint $table) {
            $table->id();
            $table->string('clave_posgrado');
            $table->string('nombre_posgrado');
            $table->string('coordinador_posgrado');
            $table->enum('genero', ['M', 'F', 'Otro']);
            $table->unsignedBigInteger('nivel_academico');
            $table->unsignedBigInteger('centro_universitario');
            $table->string('estatus')->default('Activo');
            $table->integer('anio');
            $table->unsignedBigInteger('convocatoria');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pfp_programas_posgrados');
    }
};

