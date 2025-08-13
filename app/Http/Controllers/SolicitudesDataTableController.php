<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

    class SolicitudesDataTableController extends Controller
    {
    public function index(Request $request)
    {
        $año = $request->input('anio', now()->year);
        $centroId = $request->input('centro_universitario');

        $query = DB::table('pfp_solicitudes AS s')
            ->join('pfp_datos_generales AS dg', 's.usuario_id', '=', 'dg.user_id')
            ->select([
                's.id',
                'dg.nombre_coordinador',
                'dg.codigo',
                'dg.clave_snp',
                's.modalidad',
                's.fecha_solicitud',
                DB::raw('0 as monto_rubro'),        // temporal si no hay datos en otras tablas
                DB::raw('"" as otro_rubro'),        // temporal
                DB::raw('"" as resultados_logrados'), // temporal
                DB::raw('"No" as acta_subida')        // temporal
            ])
            ->whereYear('s.created_at', $año);

        if (!empty($centroId)) {
            $query->where('dg.centro_universitario', $centroId);
        }

        $data = $query->get();

        return response()->json(['data' => $data]);
    }

}