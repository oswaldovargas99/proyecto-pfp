<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CategoriaMejora;
use App\Models\CriterioPnpc;
use App\Models\TipoBeneficiario;

class Informe extends Model
{
    use HasFactory;

    // 👉 Aquí especificamos la tabla correcta
    protected $table = 'pfp_informes';

    protected $fillable = [
        'usuario_id',
        'fecha',
        'categoria_mejora',
        'criterio_pnpc',
        'impacto_academico',
        'concepto_gasto',
        'actividad_realizada',
        'tipo_beneficiario',
        'numero_beneficiario',
        'monto_destinado',
        'comentarios',
        'informe_firmado',
    ];

    // Relaciones si las tienes
    public function categoriaMejora()
    {
        return $this->belongsTo(\App\Models\CategoriaMejora::class, 'categoria_mejora');
    }

    public function criterioPnpc()
    {
        return $this->belongsTo(\App\Models\CriterioSnp::class, 'criterio_pnpc');
    }

    public function tipoBeneficiario()
    {
        return $this->belongsTo(\App\Models\TipoBeneficiario::class, 'tipo_beneficiario');
    }
}
