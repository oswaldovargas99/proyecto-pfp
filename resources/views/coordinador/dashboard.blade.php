<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Dashboard del Coordinador</h2>
    </x-slot>

    <div class="py-4 px-6">
        <div class="bg-white shadow rounded p-6">
            <p class="text-gray-700">Bienvenido {{ auth()->user()->name }}.</p>
            <p class="text-gray-600 mt-2">Desde aquí puedes consultar y validar las solicitudes de tu Centro Universitario.</p>

            <a href="{{ route('coordinador.solicitudes.index') }}"
               class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                Ver Solicitudes Capturadas
            </a>
        </div>
    </div>
</x-app-layout>
