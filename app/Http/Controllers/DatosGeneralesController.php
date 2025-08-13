<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CentroUniversitario;
use App\Models\ProgramaPosgrado;
use App\Models\NivelEstudio;
use App\Models\Orientacion;
use App\Models\Modalidad;
use App\Models\NivelAcademico;
use App\Models\DatosGenerales;

class DatosGeneralesController extends Controller
{
    public function create()
    {
        $datos = DatosGenerales::where('user_id', Auth::id())->first();

        if ($datos) {
            return redirect()->route('datos-generales.edit', $datos->id);
        }

        return view('usuario.datos-generales.datos-generales', [
            'centros' => CentroUniversitario::all(),
            'programas' => ProgramaPosgrado::all(),
            'niveles_estudios' => NivelEstudio::all(),
            'orientaciones' => Orientacion::all(),
            'modalidades' => Modalidad::all(),
            'niveles_academicos' => NivelAcademico::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'centro_universitario' => 'required',
            'nombre_posgrado' => 'required',
            'nivel_academico' => 'required',
            'orientacion' => 'required',
            'modalidad' => 'required',
            'codigo' => 'required',
            'clave_snp' => 'required',
            'nombre_coordinador' => 'required',
            'correo_institucional' => 'required|email',
            'correo_alternativo' => 'nullable|email',
            'telefono' => 'required',
            'extension' => 'nullable',
            'celular' => 'required',
            'nivel_estudio' => 'required',
            'nombre_asistente' => 'required',
            'correo_asistente' => 'required|email',
            'telefono_asistente' => 'required',
            'extension_asistente' => 'nullable',
            'celular_asistente' => 'required',
        ]);

        $datos = new DatosGenerales();
        $datos->fill($request->except('_token'));
        $datos->user_id = Auth::id();
        $datos->save();

        return redirect()->route('datos-generales.edit', $datos->id)
                         ->with('success', 'Datos generales guardados correctamente.');
    }

    public function edit($id)
    {
        $datos = DatosGenerales::where('user_id', Auth::id())->findOrFail($id);

        return view('usuario.datos-generales.datos-generales-edit', [
            'datos' => $datos,
            'centros' => CentroUniversitario::all(),
            'programas' => ProgramaPosgrado::all(),
            'niveles_estudios' => NivelEstudio::all(),
            'orientaciones' => Orientacion::all(),
            'modalidades' => Modalidad::all(),
            'niveles_academicos' => NivelAcademico::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'centro_universitario' => 'required',
            'nombre_posgrado' => 'required',
            'nivel_academico' => 'required',
            'orientacion' => 'required',
            'modalidad' => 'required',
            'codigo' => 'required',
            'clave_snp' => 'required',
            'nombre_coordinador' => 'required',
            'correo_institucional' => 'required|email',
            'correo_alternativo' => 'nullable|email',
            'telefono' => 'required',
            'extension' => 'nullable',
            'celular' => 'required',
            'nivel_estudio' => 'required',
            'nombre_asistente' => 'required',
            'correo_asistente' => 'required|email',
            'telefono_asistente' => 'required',
            'extension_asistente' => 'nullable',
            'celular_asistente' => 'required',
        ]);

        $datos = DatosGenerales::where('user_id', Auth::id())->findOrFail($id);
        $datos->update($request->except(['_token', '_method']));

        return redirect()->route('datos-generales.edit', $id)
                         ->with('success', 'Datos generales actualizados correctamente.');
    }

    public function index()
    {
        $datos = DatosGenerales::latest()->get();

        return view('coordinador.datos-tabla', compact('datos'));
    }
}
