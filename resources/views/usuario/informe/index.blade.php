<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            Listado de Informes
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-6 px-4" x-data="{ search: '' }">
        {{-- Alertas --}}
        @foreach (['success' => 'green', 'updated' => 'yellow', 'deleted' => 'red'] as $type => $color)
            @if (session($type))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show"
                    class="mb-4 bg-{{ $color }}-100 border-l-4 border-{{ $color }}-500 text-{{ $color }}-700 p-4 rounded shadow-sm">
                    {{ session($type) }}
                </div>
            @endif
        @endforeach

        {{-- Barra superior --}}
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 space-y-4 sm:space-y-0">
            <div class="relative w-full sm:w-1/2">
                <input x-model="search" type="text" placeholder="Buscar informe..." class="w-full px-4 py-2 pl-10 rounded-lg border shadow focus:outline-none focus:ring focus:border-blue-300">
                <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.818a1 1 0 01-1.414 1.414l-4.818-4.817A6 6 0 012 8z"/>
                </svg>
            </div>
            <a href="{{ route('informe.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
                + Nuevo Informe
            </a>
        </div>

        {{-- Contenedor de tabla --}}
        <div class="overflow-x-auto rounded-xl shadow bg-white">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr class="text-left text-gray-600 uppercase tracking-wider">
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Categoría</th>
                        <th class="px-6 py-3">Criterio</th>
                        <th class="px-6 py-3">Beneficiario</th>
                        <th class="px-6 py-3">Impacto</th>
                        <th class="px-6 py-3">Actividad</th>
                        <th class="px-6 py-3">Monto</th>
                        <th class="px-6 py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($informes as $informe)
                        <tr x-show="
                            search === '' ||
                            '{{ strtolower($informe->categoriaMejora->categoria ?? '') }}'.includes(search.toLowerCase()) ||
                            '{{ strtolower($informe->criterioPnpc->criterio ?? '') }}'.includes(search.toLowerCase()) ||
                            '{{ strtolower($informe->tipoBeneficiario->tipo ?? '') }}'.includes(search.toLowerCase()) ||
                            '{{ strtolower($informe->impacto_academico) }}'.includes(search.toLowerCase()) ||
                            '{{ strtolower($informe->actividad_realizada) }}'.includes(search.toLowerCase()) ||
                            '{{ $informe->monto_destinado }}'.includes(search.toLowerCase())
                        ">
                            <td class="px-6 py-3 text-gray-700">{{ $loop->iteration + (($informes->currentPage() - 1) * $informes->perPage()) }}</td>
                            <td class="px-6 py-3">{{ $informe->categoriaMejora->categoria ?? '-' }}</td>
                            <td class="px-6 py-3">{{ $informe->criterioPnpc->criterio ?? '-' }}</td>
                            <td class="px-6 py-3">{{ $informe->tipoBeneficiario->tipo ?? '-' }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ Str::limit($informe->impacto_academico, 40) }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ Str::limit($informe->actividad_realizada, 40) }}</td>
                            <td class="px-6 py-3 font-medium text-green-700">${{ number_format($informe->monto_destinado, 2) }}</td>
                            <td class="px-6 py-3 text-center space-x-2">
                                <a href="{{ route('informe.show', $informe->id) }}" title="Ver" class="text-indigo-600 hover:text-indigo-800">
                                    <svg class="w-5 h-5 inline" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5C21.27 7.61 17 4.5 12 4.5zM12 17a5 5 0 110-10 5 5 0 010 10z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('informe.edit', $informe->id) }}" title="Editar" class="text-yellow-500 hover:text-yellow-600">
                                    <svg class="w-5 h-5 inline" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M4 21h4l11-11-4-4L4 17v4zm14.7-13.3l-2.4-2.4 1.4-1.4 2.4 2.4-1.4 1.4z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('informe.destroy', $informe->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('¿Eliminar este informe?')" title="Eliminar"
                                        class="text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5 inline" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M6 19a2 2 0 002 2h8a2 2 0 002-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-gray-400 px-6 py-6">No hay informes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        <div class="mt-6">
            {{ $informes->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>
