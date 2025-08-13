<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // METODO INDEX USUARIO
    public function index()
    {
        return view('usuario.dashboard');
    }

}
