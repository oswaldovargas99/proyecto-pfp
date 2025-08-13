<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CentroUniversitario;
use App\Models\ProgramaPosgrado;
use App\Models\NivelAcademico;
use App\Models\Orientacion;
use App\Models\Modalidad;
use App\Models\NivelEstudio;

class DatosGenerales extends Model
{
    // Nombre correcto de la tabla
    protected $table = 'pfp_datos_generales';

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'user_id',
        'centro_universitario',
        'nombre_posgrado',
        'nivel_academico',
        'orientacion',
        'modalidad',
        'codigo',
        'clave_snp',
        'nombre_coordinador',
        'correo_institucional',
        'correo_alternativo',
        'telefono',
        'extension',
        'celular',
        'nivel_estudio',
        'nombre_asistente',
        'correo_asistente',
        'telefono_asistente',
        'extension_asistente',
        'celular_asistente'
    ];

    /**
     * Relaciones con tablas foráneas
     */

    // Centro Universitario
    public function centro()
    {
        return $this->belongsTo(CentroUniversitario::class, 'centro_universitario', 'id');
    }

    // Programa de Posgrado
    public function programaPosgrado()
    {
        return $this->belongsTo(ProgramaPosgrado::class, 'nombre_posgrado', 'id');
    }

    // Nivel Académico
    public function nivel()
    {
        return $this->belongsTo(NivelAcademico::class, 'nivel_academico', 'id');
    }

    // Orientación
    public function orientacion()
    {
        return $this->belongsTo(Orientacion::class, 'orientacion', 'id');
    }

    // Modalidad
    public function modalidad()
    {
        return $this->belongsTo(Modalidad::class, 'modalidad', 'id');
    }

    // Nivel de Estudios
    public function nivelEstudio()
    {
        return $this->belongsTo(NivelEstudio::class, 'nivel_estudio', 'id');
    }
}
