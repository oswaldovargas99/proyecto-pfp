<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pfp_informes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id');
            $table->date('fecha');
            $table->unsignedBigInteger('categoria_mejora');
            $table->unsignedBigInteger('criterio_pnpc');
            $table->text('impacto_academico');
            $table->text('concepto_gasto');
            $table->text('actividad_realizada');
            $table->unsignedBigInteger('tipo_beneficiario');
            $table->integer('numero_beneficiario');
            $table->decimal('monto_destinado', 10, 2);
            $table->text('comentarios')->nullable();
            $table->string('informe_firmado')->nullable();

            $table->timestamps();

            // Llaves foráneas (asegúrate de que estas tablas existan previamente)
            $table->foreign('usuario_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('categoria_mejora')->references('id')->on('pfp_categorias_mejoras')->onDelete('cascade');
            $table->foreign('criterio_pnpc')->references('id')->on('pfp_criterios_snp')->onDelete('cascade');
            $table->foreign('tipo_beneficiario')->references('id')->on('pfp_tipos_beneficiarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pfp_informes');
    }
};

