<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Informe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InformeController extends Controller
{
    public function index()
    {
        $informes = Informe::with(['categoriaMejora', 'criterioPnpc', 'tipoBeneficiario'])
            ->where('usuario_id', Auth::id())
            ->paginate(5);

        return view('usuario.informe.index', compact('informes'));
    }

    public function create()
    {
        $categorias = \DB::table('pfp_categorias_mejoras')->get();
        $criterios = \DB::table('pfp_criterios_snp')->get();
        $beneficiarios = \DB::table('pfp_tipos_beneficiarios')->get();

        return view('usuario.informe.create', compact('criterios', 'categorias', 'beneficiarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'categoria_mejora' => 'required|exists:pfp_categorias_mejoras,id',
            'criterio_pnpc' => 'required|exists:pfp_criterios_snp,id',
            'impacto_academico' => 'required|string',
            'concepto_gasto' => 'required|string',
            'actividad_realizada' => 'required|string',
            'tipo_beneficiario' => 'required|exists:pfp_tipos_beneficiarios,id',
            'numero_beneficiario' => 'required|integer|min:1',
            'monto_destinado' => 'required|numeric|min:0',
            'comentarios' => 'nullable|string',
            'informe_firmado' => 'required|mimes:pdf|max:2048',
        ]);

        $informe = new Informe($request->except('informe_firmado'));
        $informe->usuario_id = Auth::id();

        if ($request->hasFile('informe_firmado')) {
            $filename = Auth::id() . '-informe_convocatoria_2025.pdf';
            $path = $request->file('informe_firmado')->storeAs('public/informes', $filename);
            $informe->informe_firmado = str_replace('public/', '', $path);
        }

        $informe->save();

        return redirect()->route('informe.index')->with('success', 'Informe registrado correctamente.');
    }

    public function show($id)
    {
        $informe = Informe::with(['categoriaMejora', 'criterioPnpc', 'tipoBeneficiario'])
            ->where('id', $id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        return view('usuario.informe.show', compact('informe'));
    }

    public function edit($id)
    {
        $informe = Informe::where('id', $id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        $categorias = \DB::table('pfp_categorias_mejoras')->get();
        $criterios = \DB::table('pfp_criterios_snp')->get();
        $beneficiarios = \DB::table('pfp_tipos_beneficiarios')->get();

        return view('usuario.informe.edit', compact('informe', 'criterios', 'categorias', 'beneficiarios'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha' => 'required|date',
            'categoria_mejora' => 'required|exists:pfp_categorias_mejoras,id',
            'criterio_pnpc' => 'required|exists:pfp_criterios_snp,id',
            'impacto_academico' => 'required|string',
            'concepto_gasto' => 'required|string',
            'actividad_realizada' => 'required|string',
            'tipo_beneficiario' => 'required|exists:pfp_tipos_beneficiarios,id',
            'numero_beneficiario' => 'required|integer|min:1',
            'monto_destinado' => 'required|numeric|min:0',
            'comentarios' => 'nullable|string',
            'informe_firmado' => 'nullable|mimes:pdf|max:2048',
        ]);

        $informe = Informe::where('id', $id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        $informe->fill($request->except('informe_firmado'));

        if ($request->hasFile('informe_firmado')) {
            if ($informe->informe_firmado) {
                Storage::delete('public/' . $informe->informe_firmado);
            }

            $filename = Auth::id() . '-informe_convocatoria_2025.pdf';
            $path = $request->file('informe_firmado')->storeAs('public/informes', $filename);
            $informe->informe_firmado = str_replace('public/', '', $path);
        }

        $informe->save();

        return redirect()->route('informe.index')->with('updated', 'Informe actualizado correctamente.');
    }

    public function destroy($id)
    {
        $informe = Informe::where('id', $id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        if ($informe->informe_firmado) {
            Storage::delete('public/' . $informe->informe_firmado);
        }

        $informe->delete();

        return redirect()->route('informe.index')->with('deleted', 'Informe eliminado correctamente.');
    }
}
