<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NivelEstudio extends Model
{
    protected $table = 'pfp_niveles_estudios';
    public $timestamps = true;

    protected $fillable = [
        'nivel_estudios'
    ];
}

