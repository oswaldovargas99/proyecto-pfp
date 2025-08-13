<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800 leading-tight">Detalle del Centro Universitario</h2></x-slot>
    <div class="py-6 px-4 max-w-4xl mx-auto">
        <div class="bg-white rounded shadow p-6">
            <p><strong>Centro Universitario:</strong> {{ $centro->centro_universitario }}</p>
            <p><strong>Responsable:</strong> {{ $centro->nombre_rector }}</p>
            <p><strong>Tipo:</strong> {{ $centro->tipo_centro_universitario }}</p>
            <p><strong>Siglas:</strong> {{ $centro->siglas }}</p>
            <p><strong>Dirección:</strong> {{ $centro->direccion }}</p>
            <p><strong>Teléfonos:</strong> {{ $centro->telefonos }}</p>
            <p><strong>Sitio web:</strong> {{ $centro->sitio_web }}</p>
            <p><strong>Colonia:</strong> {{ $centro->colonia }}</p>
            <p><strong>Código Postal:</strong> {{ $centro->codigo_postal }}</p>
            <p><strong>Municipio:</strong> {{ $centro->municipio }}</p>
            <p><strong>Estado:</strong> {{ $centro->estado }}</p>
            <p><strong>País:</strong> {{ $centro->pais }}</p>
            <p><strong>Vigente:</strong> {{ $centro->vigente }}</p>
  
        <div class="mt-6 flex justify-between items-center">
            <a href="{{ route('admin.centros.index') }}"
            class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
            ← Regresar
            </a>
        </div>

    </div>
</x-app-layout>
