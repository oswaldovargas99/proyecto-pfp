@php use Carbon\Carbon; @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Otros Rubros') }}
        </h2>
    </x-slot>

    <div class="py-6 px-4 max-w-7xl mx-auto">

        <!-- ✅ Alertas del sistema -->
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 border border-green-300">
                {{ session('success') }}
            </div>
        @elseif(session('warning'))
            <div class="mb-4 px-4 py-3 rounded bg-yellow-100 text-yellow-800 border border-yellow-300">
                {{ session('warning') }}
            </div>
        @elseif(session('danger'))
            <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 border border-red-300">
                {{ session('danger') }}
            </div>
        @endif

        <!-- ✅ Botón de agregar nuevo rubro -->
        <div class="text-right mb-6" style="max-width: 1100px; margin: 2 auto;">
            <a href="{{ route('otros-rubros.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                + Agregar Rubro
            </a>
        </div>

        <!-- ✅ Tabla con acordeón -->
        <div x-data="{ open1: true }" class="bg-white border rounded shadow" style="max-width: 1000px; margin: 0 auto;">
            <button type="button" @click="open1 = !open1" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
                Lista de Otros Rubros
            </button>
            <div x-show="open1" x-transition class="p-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border rounded">
                        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                            <tr>
                                <th class="px-3 py-3 border text-center">#</th>
                                <th class="px-4 py-3 border text-center">Rubro</th>
                                <th class="px-4 py-3 border">Descripción</th>
                                <th class="px-4 py-3 border text-center">Monto</th>
                                <th class="px-4 py-3 border text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rubros as $index => $rubro)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 border text-center">{{ $loop->iteration + ($rubros->currentPage() - 1) * $rubros->perPage() }}</td>
                                    <td class="px-4 py-2 border text-center">{{ $rubro->rubro }}</td>
                                    <td class="px-4 py-2 border">{{ $rubro->descripcion }}</td>
                                    <td class="px-4 py-2 border text-center">${{ number_format($rubro->monto, 2) }}</td>
                                    <td class="px-4 py-2 border whitespace-nowrap space-x-1 text-center">
                                        <a href="{{ route('otros-rubros.show', $rubro->id) }}"
                                           class="inline-block bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1 rounded">
                                            Ver
                                        </a>
                                        <a href="{{ route('otros-rubros.edit', $rubro->id) }}"
                                           class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded">
                                            Editar
                                        </a>
                                        <form action="{{ route('otros-rubros.destroy', $rubro->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Deseas eliminar este rubro?')"
                                                    class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1 rounded">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-gray-500">No hay rubros registrados.</td>
                                </tr>
                            @endforelse

                            <!-- ✅ Total de montos -->
                            <tr class="bg-gray-100 font-semibold">
                                <td colspan="3" class="px-4 py-2 text-right">Total:</td>
                                <td class="px-4 py-2 text-center">${{ number_format($totalMonto, 2) }}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- ✅ Paginación -->
                    <div class="mt-4">
                        {{ $rubros->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
