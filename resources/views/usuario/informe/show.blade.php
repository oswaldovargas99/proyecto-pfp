<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Detalle del Informe
        </h2>
    </x-slot>
    
    <div class="max-w-5xl mx-auto mt-10 mb-10 bg-white rounded-lg border border-gray-200 shadow p-6 space-y-4">
        <div><strong>Categoría Mejora:</strong> {{ $informe->categoriaMejora->categoria ?? '-' }}</div>
        <div><strong>Criterio SNP:</strong> {{ $informe->criterioPnpc->criterio ?? '-' }}</div>
        <div><strong>Tipo Beneficiario:</strong> {{ $informe->tipoBeneficiario->tipo ?? '-' }}</div>
        <div><strong>Nº Beneficiarios:</strong> {{ $informe->numero_beneficiario }}</div>
        <div><strong>Monto Destinado:</strong> ${{ number_format($informe->monto_destinado, 2) }}</div>
        <div><strong>Impacto Académico:</strong> {{ $informe->impacto_academico }}</div>
        <div><strong>Concepto Gasto:</strong> {{ $informe->concepto_gasto }}</div>
        <div><strong>Actividad Realizada:</strong> {{ $informe->actividad_realizada }}</div>
        <div><strong>Comentarios:</strong> {{ $informe->comentarios ?? 'N/A' }}</div>

        <div class="pt-4">
            <a href="{{ route('informe.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">
                Volver
            </a>
        </div>
    </div>
</x-app-layout>

