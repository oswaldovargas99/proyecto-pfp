<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudTema extends Model
{
    use HasFactory;

    protected $fillable = [
        'solicitud_id',
        'tema',
    ];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }
}

