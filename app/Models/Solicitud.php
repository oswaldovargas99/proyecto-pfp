<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    // Tabla asociada
    protected $table = 'pfp_solicitudes';

    // Campos asignables en masa
    protected $fillable = [
        'usuario_id',
        'fecha_solicitud',
        'modalidad',
        'objetivo',
        'justificacion',
        'resultados_esperados',
        'estado',
        'comentario_coordinador',
        'total'
    ];

    /**
     * Relación muchos a muchos con los temas
     */
    public function temas()
    {
        return $this->belongsToMany(Tema::class, 'pfp_solicitudes_temas', 'solicitud_id', 'tema_id')->withTimestamps();
    }

    /**
     * Relación con el usuario que creó la solicitud
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Relación uno a uno con los datos generales del usuario
     * usando usuario_id (solicitud) ↔ user_id (datos_generales)
     */
    public function datosGenerales()
    {
        return $this->hasOne(DatosGenerales::class, 'user_id', 'usuario_id');
    }
}
