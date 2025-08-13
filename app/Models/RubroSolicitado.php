<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RubroSolicitado extends Model
{
    use HasFactory;

    protected $table = 'pfp_rubros_solicitados';

    protected $fillable = [
        'user_id',
        'clave_rubro',
        'monto',
    ];
}

