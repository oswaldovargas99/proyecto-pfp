<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtroRubro extends Model
{
    use HasFactory;

    protected $table = 'pfp_otros_rubros';

    protected $fillable = [
        'user_id',
        'rubro',
        'descripcion',
        'monto',
        'fecha',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

