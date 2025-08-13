<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramaPosgrado extends Model
{
    use HasFactory;

    protected $table = 'pfp_programas_posgrados';

    protected $fillable = [
        'clave_posgrado',
        'nombre_posgrado',
        'coordinador_posgrado',
        'genero',
        'nivel_academico',
        'centro_universitario',
        'estatus',
        'anio',
        'convocatoria',
    ];

    // 🔽 AQUÍ van las relaciones

    public function centro()
    {
        return $this->belongsTo(CentroUniversitario::class, 'centro_universitario');
    }

    public function nivel()
    {
        return $this->belongsTo(NivelAcademico::class, 'nivel_academico');
    }

    public function convocatoria()
    {
        return $this->belongsTo(Convocatoria::class, 'convocatoria');
    }
}
