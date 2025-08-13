<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CoordinadorController extends Controller
{
    // METODO INDEX COORDINADOR
    public function index()
    {
        return view('coordinador.dashboard');
    }
}
