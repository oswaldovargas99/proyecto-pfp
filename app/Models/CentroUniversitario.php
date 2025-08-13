<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentroUniversitario extends Model
{
    use HasFactory;

    protected $table = 'pfp_centros_universitarios';

    protected $fillable = [
        'nombre_rector',
        'tipo_centro_universitario',
        'centro_universitario',
        'siglas',
        'direccion',
        'telefonos',
        'sitio_web',
        'colonia',
        'codigo_postal',
        'municipio',
        'estado',
        'pais',
        'vigente',
    ];
}


