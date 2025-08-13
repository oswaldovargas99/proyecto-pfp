<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitud;
use App\Models\Tema;
use App\Models\DatosGenerales;
use Barryvdh\DomPDF\Facade\Pdf;


class SolicitudController extends Controller
{
    /**
     * Mostrar el formulario de creación de solicitud.
     */
    public function create()
    {
        $usuarioId = auth()->id();

        // Redirigir a edición si ya existe una solicitud del usuario
        $solicitud = Solicitud::where('usuario_id', $usuarioId)->first();
        if ($solicitud) {
            return redirect()->route('solicitud.edit', $solicitud->id);
        }

        // Obtener datos generales relacionados al usuario
        $datos = DatosGenerales::where('user_id', $usuarioId)->first();
        $codigo = $datos->codigo ?? '';
        $nombre_coordinador = $datos->nombre_coordinador ?? '';

        $temas = Tema::all();

        return view('usuario.solicitud.create', compact('temas', 'codigo', 'nombre_coordinador'));
    }

    /**
     * Guardar nueva solicitud en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_solicitud' => 'required|date',
            'modalidad' => 'required|string',
            'objetivo' => 'required|string',
            'justificacion' => 'required|string',
            'resultados_esperados' => 'required|string',
            'temas' => 'array|nullable',
        ]);

        $solicitud = Solicitud::create([
            'usuario_id' => auth()->id(),
            'fecha_solicitud' => $request->fecha_solicitud,
            'modalidad' => $request->modalidad,
            'objetivo' => $request->objetivo,
            'justificacion' => $request->justificacion,
            'resultados_esperados' => $request->resultados_esperados,
        ]);

        if ($request->has('temas')) {
            $solicitud->temas()->attach($request->temas);
        }

        return redirect()->route('solicitud.edit', $solicitud->id)->with('success', 'Solicitud guardada correctamente.');
    }

    /**
     * Mostrar el formulario de edición de solicitud.
     */
    public function edit($id)
    {
        $solicitud = Solicitud::findOrFail($id);
        $temas = Tema::all();
        $temasSeleccionados = $solicitud->temas()->pluck('tema_id')->toArray();

        $datos = DatosGenerales::where('user_id', auth()->id())->first();
        $codigo = $datos->codigo ?? '';
        $nombre_coordinador = $datos->nombre_coordinador ?? '';

        return view('usuario.solicitud.edit', compact('solicitud', 'temas', 'temasSeleccionados', 'codigo', 'nombre_coordinador'));
    }

    /**
     * Actualizar la solicitud existente.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_solicitud' => 'required|date',
            'modalidad' => 'required|string',
            'objetivo' => 'required|string',
            'justificacion' => 'required|string',
            'resultados_esperados' => 'required|string',
            'temas' => 'array|nullable',
        ]);

        $solicitud = Solicitud::findOrFail($id);

        $solicitud->update([
            'fecha_solicitud' => $request->fecha_solicitud,
            'modalidad' => $request->modalidad,
            'objetivo' => $request->objetivo,
            'justificacion' => $request->justificacion,
            'resultados_esperados' => $request->resultados_esperados,
        ]);

        $solicitud->temas()->sync($request->temas ?? []);

        return redirect()->back()->with('success', 'Solicitud actualizada correctamente.');
    }

    /**
     * Generar PDF de la solicitud con estructura de 3 páginas.
     */
    public function generarPDF($id)
    {
        $solicitud = Solicitud::with([
            'temas',
            'datosGenerales.centro',
            'datosGenerales.programaPosgrado',
            'datosGenerales.modalidad'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('usuario.solicitud.pdf', compact('solicitud'))
                ->setPaper('letter');

        // Habilitar PHP embebido para dompdf
        $dompdf = $pdf->getDomPDF();
        $dompdf->set_option("isPhpEnabled", true);

        // Pie de página con número de página
        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('Arial', 'normal');

        $canvas->page_script(function ($pageNumber, $pageCount, $canvas) use ($font) {
            $text = "Página $pageNumber de $pageCount";
            $x = ($canvas->get_width() - 60) / 2;
            $y = 810; // Ajusta esta posición si se solapa con el contenido
            $canvas->text($x, $y, $text, $font, 10);
        });

        return $pdf->stream('solicitud-pfp-2025.pdf');
    }



}






