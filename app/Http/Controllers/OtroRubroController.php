<?php

namespace App\Http\Controllers;

use App\Models\OtroRubro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OtroRubroController extends Controller
{
    public function index()
    {
        // ✅ Se obtiene la lista paginada de 5 rubros para el usuario autenticado
        $rubros = OtroRubro::where('user_id', Auth::id())->paginate(5);

        // ✅ Se calcula el total general de los montos del usuario autenticado
        $totalMonto = OtroRubro::where('user_id', Auth::id())->sum('monto');

        return view('usuario.otros-rubros.index', compact('rubros', 'totalMonto'));
    }

    public function create()
    {
        return view('usuario.otros-rubros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rubro' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'monto' => 'required|numeric|min:1',
            'fecha' => 'required|date',
        ]);

        OtroRubro::create([
            'user_id' => Auth::id(),
            'rubro' => $request->rubro,
            'descripcion' => $request->descripcion,
            'monto' => $request->monto,
            'fecha' => $request->fecha,
        ]);

        return redirect()->route('otros-rubros.index')->with('success', 'Rubro registrado correctamente.');
    }

    public function show(OtroRubro $otros_rubro)
    {
        return view('usuario.otros-rubros.show', compact('otros_rubro'));
    }

    public function edit(OtroRubro $otros_rubro)
    {
        return view('usuario.otros-rubros.edit', compact('otros_rubro'));
    }

    public function update(Request $request, OtroRubro $otros_rubro)
    {
        $request->validate([
            'rubro' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'monto' => 'required|numeric|min:1',
            'fecha' => 'required|date',
        ]);

        $otros_rubro->update($request->all());

        return redirect()->route('otros-rubros.index')->with('warning', 'Rubro editado correctamente.');
    }

    public function destroy(OtroRubro $otros_rubro)
    {
        $otros_rubro->delete();

        return redirect()->route('otros-rubros.index')->with('danger', 'Rubro eliminado correctamente.');
    }
}
