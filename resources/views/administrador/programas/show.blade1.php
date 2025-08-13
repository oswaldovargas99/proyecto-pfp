
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Detalles del Programa de Posgrado
        </h2>
    </x-slot>

    <div class="py-6 px-4 max-w-4xl mx-auto">
        <div class="bg-white shadow rounded p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div><strong>Clave:</strong> {{ $programa->clave_posgrado }}</div>
                <div><strong>Nombre:</strong> {{ $programa->nombre_posgrado }}</div>
                <div><strong>Coordinador:</strong> {{ $programa->coordinador_posgrado }}</div>
                <div><strong>Género:</strong> {{ $programa->genero === 'M' ? 'Masculino' : 'Femenino' }}</div>
                <div><strong>Nivel Académico:</strong> {{ $programa->nivel_academico }}</div>
                <div><strong>Centro Universitario:</strong> {{ $programa->centro_universitario }}</div>
                <div><strong>Estatus:</strong> {{ $programa->estatus }}</div>
                <div><strong>Año:</strong> {{ $programa->anio }}</div>
                <div><strong>Convocatoria:</strong> {{ $programa->convocatoria }}</div>
            </div>

            <div class="mt-6 text-right">
                <a href="{{ route('admin.programas.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">← Volver</a>
                <a href="{{ route('admin.programas.edit', $programa->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Editar</a>
            </div>
        </div>
    </div>
</x-app-layout>
