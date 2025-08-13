<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol_id',
        'activo',
    ];

    /**
     * Los atributos que deben estar ocultos para arrays.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'activo' => 'boolean',
    ];

    /**
     * Mutador para encriptar la contraseña al asignarla.
     */
    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = bcrypt($value);
        }
    }

    /**
     * Retorna si el usuario está activo.
     */
    public function isActive()
    {
        return $this->activo;
    }

    /**
     * Nombre del rol (1: Usuario, 2: Coordinador, 3: Administrador)
     */
    public function getRolNombreAttribute()
    {
        return match($this->rol_id) {
            1 => 'Usuario',
            2 => 'Coordinador',
            3 => 'Administrador',
            default => 'Desconocido'
        };
    }


    public function datosGenerales()
    {
        return $this->hasOne(\App\Models\DatosGenerales::class, 'user_id');
    }


}
