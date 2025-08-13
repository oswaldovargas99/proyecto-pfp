<?php

namespace App\Http\Controllers;

use App\Models\CentroUniversitario;
use Illuminate\Http\Request;

class CentroUniversitarioController extends Controller
{


    // ✅ MËTODO INDEX
    public function index()
    {
        //$centros = CentroUniversitario::paginate(5); // ✅ Paginador
        $centros = CentroUniversitario::orderBy('siglas', 'asc')->paginate(5); //✅ Paginador

        return view('administrador.centros.index', compact('centros'));
    }


    // ✅ MËTODO CREATE
    public function create()
    {
        return view('administrador.centros.create');
    }


    // ✅ MËTODO STORE
    public function store(Request $request)
    {
        $request->validate([
            'nombre_rector' => 'required|string|max:255',
            'tipo_centro_universitario' => 'required|in:Centro Universitario Metropolitano,Centro Universitario Regional',
            'centro_universitario' => 'required|string|max:255',
            'siglas' => 'required|string|max:50',
            'direccion' => 'required|string|max:255',
            'telefonos' => 'required|string|max:50',
            'sitio_web' => 'nullable|url',
            'colonia' => 'nullable|string|max:100',
            'codigo_postal' => 'nullable|string|max:10',
            'municipio' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'pais' => 'required|string|max:100',
            'vigente' => 'required|in:0,1',

        ]);

        CentroUniversitario::create($request->all());

        return redirect()->route('admin.centros.index')->with('success', 'Centro Universitario creado correctamente.');

    }


    // ✅ MËTODO EDIT
    public function edit(CentroUniversitario $centro)
    {
        return view('administrador.centros.edit', compact('centro'));
    }


    // ✅ MËTODO UPDATE
    public function update(Request $request, CentroUniversitario $centro)
    {
        $request->validate([
            'nombre_rector' => 'required|string|max:255',
            'tipo_centro_universitario' => 'required|in:Centro Universitario Metropolitano,Centro Universitario Regional',
            'centro_universitario' => 'required|string|max:255',
            'siglas' => 'required|string|max:50',
            'direccion' => 'required|string|max:255',
            'telefonos' => 'required|string|max:50',
            'sitio_web' => 'nullable|url',
            'colonia' => 'nullable|string|max:100',
            'codigo_postal' => 'nullable|string|max:10',
            'municipio' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'pais' => 'required|string|max:100',
            'vigente' => 'required|in:0,1',

        ]);

        $centro->update($request->all());

        return redirect()->route('admin.centros.index')->with('warning', 'Centro Universitario actualizado correctamente.');

    }


    // ✅ MËTODO DESTROY
    public function destroy(CentroUniversitario $centro)
    {
        $centro->delete();

        return redirect()->route('admin.centros.index')->with('danger', 'Centro Universitario eliminado correctamente.');

    }

    
    // ✅ MËTODO SHOW
    public function show(CentroUniversitario $centro)
    {
        return view('administrador.centros.show', compact('centro'));
    }


}
