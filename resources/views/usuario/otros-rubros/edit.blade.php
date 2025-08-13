@php use Carbon\Carbon; @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Editar Rubro') }}
        </h2>
    </x-slot>

    <div class="py-4 px-4 max-w-7xl mx-auto">
        <div x-data="{ open1: true }" class="bg-white border rounded shadow" style="max-width: 1000px; margin: 0 auto;">
            <button type="button" @click="open1 = !open1" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
                Formulario: Editar Rubro
            </button>
            <div x-show="open1" x-transition class="p-4 space-y-6">
                <form action="{{ route('otros-rubros.update', $otros_rubro->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="rubro" class="block font-medium text-sm text-gray-700">Rubro</label>
                            <input type="text" name="rubro" id="rubro" value="{{ old('rubro', $otros_rubro->rubro) }}" required
                                   class="w-full mt-1 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="monto" class="block font-medium text-sm text-gray-700">Monto</label>
                            <input type="number" name="monto" id="monto" min="1" step="0.01" value="{{ old('monto', $otros_rubro->monto) }}" required
                                   class="w-full mt-1 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="fecha" class="block font-medium text-sm text-gray-700">Fecha</label>
                            <input type="date" name="fecha" id="fecha" value="{{ old('fecha', $otros_rubro->fecha) }}" required
                                   class="w-full mt-1 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="descripcion" class="block font-medium text-sm text-gray-700">Descripción</label>
                            <textarea name="descripcion" id="descripcion" rows="3"
                                      class="w-full mt-1 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('descripcion', $otros_rubro->descripcion) }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('otros-rubros.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">
                            ← Volver a la lista
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>