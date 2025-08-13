@php use Carbon\Carbon; @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Detalle del Rubro') }}
        </h2>
    </x-slot>

    <div class="py-6 px-4 max-w-7xl mx-auto">

        <div class="bg-white border rounded shadow p-6 space-y-6" style="max-width: 850px; margin: 0 auto;">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-700">Rubro:</h3>
                    <p class="text-base text-gray-900">{{ $otros_rubro->rubro }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-700">Monto:</h3>
                    <p class="text-base text-gray-900">${{ number_format($otros_rubro->monto, 2) }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-700">Fecha:</h3>
                    <p class="text-base text-gray-900">{{ Carbon::parse($otros_rubro->fecha)->format('d/m/Y') }}</p>
                </div>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-700">Descripción:</h3>
                <p class="text-base text-gray-900 whitespace-pre-line">{{ $otros_rubro->descripcion }}</p>
            </div>
        </div>

        <!-- ✅ Botón debajo del card -->
        <div class="text-left mt-4" style="max-width: 850px; margin: 0 auto;">
            <a href="{{ route('otros-rubros.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">
                ← Volver a la lista
            </a>
        </div>
    </div>
</x-app-layout>