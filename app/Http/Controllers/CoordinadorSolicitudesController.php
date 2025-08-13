<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CoordinadorSolicitudesExport;

class CoordinadorSolicitudesController extends Controller
{

    public function index(Request $request)
    {
        $año = $request->input('anio', now()->year);

        // Obtener el ID del centro universitario del coordinador autenticado
        $centroId = auth()->user()->centro_universitario;

        $solicitudes = Solicitud::with(['datosGenerales.programaPosgrado', 'datosGenerales.centro'])
            ->whereHas('datosGenerales', function ($query) use ($centroId) {
                $query->where('centro_universitario', $centroId);
            })
            ->whereYear('created_at', $año)
            ->get();

        return view('coordinador.solicitudes.index', compact('solicitudes', 'año'));
    }


    public function exportarExcel(Request $request)
    {
        $año = $request->input('anio', now()->year);
        return Excel::download(new CoordinadorSolicitudesExport($año), "solicitudes_{$año}.xlsx");
    }

    public function updateEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:validado,rechazado',
            'comentario' => 'nullable|string|max:1000',
        ]);

        $solicitud = Solicitud::findOrFail($id);
        $solicitud->estado = $request->estado;
        $solicitud->comentario_coordinador = $request->comentario;
        $solicitud->save();

        return redirect()->back()->with('success', 'Solicitud actualizada correctamente.');
    }
}
