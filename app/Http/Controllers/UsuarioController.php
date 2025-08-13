<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    /**
     * Muestra el dashboard principal para el usuario con rol = 1.
     */
    public function index()
    {
        if (Auth::check() && Auth::user()->rol === 1) {
            return view('usuario.dashboard');
        }

        abort(403, 'Acceso no autorizado.');
    }
}



