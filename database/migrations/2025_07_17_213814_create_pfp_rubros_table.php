<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pfp_rubros', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->unique(); // Ej: 2111
            $table->string('nombre'); // Ej: Materiales, útiles y equipos menores de oficina
            $table->string('categoria'); // Ej: 2000 - MATERIALES Y SUMINISTROS
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pfp_rubros');
    }
};

