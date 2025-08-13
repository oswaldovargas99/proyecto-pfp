<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Vista corregida a la carpeta 'administrador'
        return view('administrador.dashboard');
    }
}
