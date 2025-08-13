<?php

namespace App\Http\Controllers;

use App\Models\Rubro;
use Illuminate\Http\Request;
use App\Models\RubroSolicitado;
use Illuminate\Support\Facades\Auth;


class RubroController extends Controller
{

        // MÉTODO INDEX
        public function index()
        {
            // Obtener todos los rubros disponibles
            $rubros = Rubro::orderBy('clave')->get();

            // Obtener los rubros guardados por el usuario autenticado (si existen)
            $rubrosGuardados = RubroSolicitado::where('user_id', auth()->id())
                ->get()
                ->keyBy('clave_rubro');

            // Si no hay resultados, asegurar una colección vacía
            if (is_null($rubrosGuardados)) {
                $rubrosGuardados = collect();
            }

            // Retornar la vista con los datos
            return view('usuario.rubros.index', compact('rubros', 'rubrosGuardados'));
        }

        // MÉTODO STORE
        public function store(Request $request)
        {

            // Lógica para guardar rubros seleccionados si aplica
            $data = $request->input('rubros');
            $userId = Auth::id();

            // Limpiar registros anteriores si se desea sobrescribir
            RubroSolicitado::where('user_id', $userId)->delete();

            foreach ($data as $clave => $monto) {
                if ($monto > 0) {
                    RubroSolicitado::create([
                        'user_id' => $userId,
                        'clave_rubro' => $clave,
                        'monto' => $monto,
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Rubros guardados correctamente.');
        }

        // MÉTODO UPDATE
        public function update(Request $request, $clave)
        {
            $request->validate([
                'monto' => 'required|numeric|min:0'
            ]);

            RubroSolicitado::updateOrCreate(
                ['user_id' => auth()->id(), 'clave_rubro' => $clave],
                ['monto' => $request->monto]
            );

            return response()->json(['success' => true]);
        }

        // MÉTODO DESTROY
        public function destroy($clave)
        {
            RubroSolicitado::where('user_id', auth()->id())
                ->where('clave_rubro', $clave)
                ->delete();

            return redirect()->back()->with('success', 'Rubro eliminado correctamente.');
        }

}



