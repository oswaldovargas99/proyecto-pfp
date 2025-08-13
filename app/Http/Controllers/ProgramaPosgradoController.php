<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProgramaPosgrado;
use Illuminate\Support\Facades\DB;
use App\Models\CentroUniversitario;
use App\Models\NivelAcademico;




class ProgramaPosgradoController extends Controller
{

    //MÉTODO INDEX
    public function index()
    {
        //$programas = ProgramaPosgrado::all();
        $programas = ProgramaPosgrado::paginate(5); // o cualquier número por página

        return view('administrador.programas.index', compact('programas'));
    }


    //MÉTODO CREATE
    public function create()
    {
        $centros = DB::table('pfp_centros_universitarios')->get();
        $niveles = DB::table('pfp_niveles_academicos')->get();

        return view('administrador.programas.create', compact('centros', 'niveles'));
    }


    //MÉTODO STORE
    public function store(Request $request)
    {
        $request->validate([
            'clave_posgrado' => 'required|string|max:50',
            'nombre_posgrado' => 'required|string|max:255',
            'coordinador_posgrado' => 'required|string|max:255',
            'genero' => 'required|in:M,F',
            'nivel_academico' => 'required|exists:pfp_niveles_academicos,id',
            'centro_universitario' => 'required|exists:pfp_centros_universitarios,id',
            'estatus' => 'required|in:Activo,Inactivo',
            'anio' => 'required|digits:4|integer|min:2000|max:' . date('Y'),
            'convocatoria' => 'required|string|max:100',
        ]);

        ProgramaPosgrado::create([
            'clave_posgrado' => $request->clave_posgrado,
            'nombre_posgrado' => $request->nombre_posgrado,
            'coordinador_posgrado' => $request->coordinador_posgrado,
            'genero' => $request->genero,
            'nivel_academico' => $request->nivel_academico,
            'centro_universitario' => $request->centro_universitario,
            'estatus' => $request->estatus,
            'anio' => $request->anio,
            'convocatoria' => $request->convocatoria,
        ]);

        return redirect()->route('admin.programas.index')->with('success', 'Programa creado correctamente.');
    }


    //MÉTODO EDIT
    public function edit($id)
    {
        $programa = ProgramaPosgrado::findOrFail($id);
        $centros = DB::table('pfp_centros_universitarios')->get();
        $niveles = DB::table('pfp_niveles_academicos')->get();

        return view('administrador.programas.edit', compact('programa', 'centros', 'niveles'));
    }


    //MÉTODO UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'clave_posgrado' => 'required|string|max:50',
            'nombre_posgrado' => 'required|string|max:255',
            'coordinador_posgrado' => 'required|string|max:255',
            'genero' => 'required|in:M,F',
            'nivel_academico' => 'required|exists:pfp_niveles_academicos,id',
            'centro_universitario' => 'required|exists:pfp_centros_universitarios,id',
            'estatus' => 'required|in:Activo,Inactivo',
            'anio' => 'required|digits:4|integer|min:2000|max:' . date('Y'),
            'convocatoria' => 'required|string|max:100',
        ]);

        $programa = ProgramaPosgrado::findOrFail($id);
        $programa->update([
            'clave_posgrado' => $request->clave_posgrado,
            'nombre_posgrado' => $request->nombre_posgrado,
            'coordinador_posgrado' => $request->coordinador_posgrado,
            'genero' => $request->genero,
            'nivel_academico' => $request->nivel_academico,
            'centro_universitario' => $request->centro_universitario,
            'estatus' => $request->estatus,
            'anio' => $request->anio,
            'convocatoria' => $request->convocatoria,
        ]);

        return redirect()->route('admin.programas.index')->with('warning', 'Programa actualizado correctamente.');
    }


    //MÉTODO DESTROY
    public function destroy($id)
    {
        ProgramaPosgrado::destroy($id);
        return redirect()->route('programas.index')->with('danger', 'Programa eliminado.');
    }


    //MÉTODO SHOW
    public function show($id)
    {
        $programa = ProgramaPosgrado::findOrFail($id);
        return view('administrador.programas.show', compact('programa'));
    }

}

