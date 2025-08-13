<?php

namespace App\Exports;

use App\Models\Solicitud;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CoordinadorSolicitudesExport implements FromCollection, WithHeadings
{
    protected $año;

    public function __construct($año)
    {
        $this->año = $año;
    }

    public function collection()
    {
        $centroId = Auth::user()->centro_universitario_id;

        return Solicitud::with(['datosGenerales.programaPosgrado', 'datosGenerales.centro', 'datosGenerales.nivel'])
            ->whereHas('datosGenerales', function ($q) use ($centroId) {
                $q->where('centro_universitario_id', $centroId);
            })
            ->whereYear('created_at', $this->año)
            ->get()
            ->map(function ($solicitud) {
                return [
                    $solicitud->datosGenerales->centro->centro_universitario ?? '',
                    $solicitud->datosGenerales->codigo ?? '',
                    $solicitud->datosGenerales->nombre_coordinador ?? '',
                    $solicitud->datosGenerales->nivel->nombre ?? '',
                    $solicitud->datosGenerales->clave_snp ?? '',
                    $solicitud->datosGenerales->programaPosgrado->nombre ?? '',
                    $solicitud->total ?? 0,
                ];
            });
    }

    public function headings(): array
    {
        return ['Centro Universitario', 'Código', 'Coordinador', 'Nivel Académico', 'Clave SNP', 'Programa Posgrado', 'Total'];
    }
}
