<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Documentacion;

class DocumentacionController extends Controller
{
    public function create()
    {
        $documentacion = Documentacion::where('usuario_id', auth()->id())->first();
        return view('usuario.documentacion.create', compact('documentacion'));
    }

    public function store(Request $request)
    {
        $data = [];
        $usuarioId = auth()->id();

        $validated = $request->validate([
            'acta_junta' => 'nullable|file|mimes:pdf',
            'carta_no_adeudo' => 'nullable|file|mimes:pdf',
            'p3e' => 'nullable|file|mimes:pdf',
            'solicitud_firmado' => 'nullable|file|mimes:pdf',
            'informe_firmado' => 'nullable|file|mimes:pdf',
        ]);

        foreach ($validated as $field => $file) {
            if ($file) {
                $fileName = "{$usuarioId}-{$field}_convocatoria_2025.pdf";
                $path = $file->storeAs('documentacion', $fileName, 'public');
                $data[$field] = $path;
            }
        }

        $data['usuario_id'] = $usuarioId;

        Documentacion::updateOrCreate(
            ['usuario_id' => $usuarioId],
            $data
        );

        return redirect()->route('documentacion.create')->with('success', 'Documentos guardados correctamente.');
    }
}
