<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Rubros') }}
        </h2>
    </x-slot>

    <div class="py-6 px-4 max-w-7xl mx-auto" 
         x-data="{
            rubrosSeleccionados: @js(($rubrosGuardados ?? collect())->mapWithKeys(fn($r) => [$r->clave_rubro => $r->monto])),
            montoAsignado: 105000,
            get total() {
                return Object.values(this.rubrosSeleccionados).reduce((a, b) => parseFloat(a) + parseFloat(b || 0), 0).toFixed(2);
            }
         }">

        {{-- Formulario --}}
        <form action="{{ route('rubros.store') }}" method="POST">
            @csrf

            {{-- Filtro y búsqueda --}}
            <div class="bg-white p-6 rounded shadow mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium">Buscar rubro:</label>
                        <input type="text" id="searchInput" class="w-full border rounded px-3 py-1" placeholder="Escribe una palabra clave...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Filtrar por categoría:</label>
                        <select id="categoryFilter" class="w-full border rounded px-3 py-1">
                            <option value="">-- Todas las categorías --</option>
                            <option value="2000">2000 - MATERIALES Y SUMINISTROS</option>
                            <option value="3000">3000 - SERVICIOS GENERALES</option>
                            <option value="4000">4000 - TRANSFERENCIAS Y SUBSIDIOS</option>
                        </select>
                    </div>
                </div>

                {{-- Tabla de Rubros --}}
                <table class="w-full text-sm border" id="rubrosTable">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-2">Clave</th>
                            <th class="p-2">Nombre del Rubro</th>
                            <th class="p-2">Categoría</th>
                            <th class="p-2 text-right">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rubros as $rubro)
                            <tr class="border-b rubro-row"
                                data-clave="{{ $rubro->clave }}"
                                data-nombre="{{ strtolower($rubro->nombre) }}"
                                data-categoria="{{ substr($rubro->categoria, 0, 4) }}">
                                <td class="p-2">{{ $rubro->clave }}</td>
                                <td class="p-2">{{ $rubro->nombre }}</td>
                                <td class="p-2">{{ $rubro->categoria }}</td>
                                <td class="p-2 text-right">
                                    <input type="number" min="0" step="0.01"
                                           class="border rounded px-2 py-1 w-24 text-right"
                                           placeholder="0.00"
                                           x-model="rubrosSeleccionados['{{ $rubro->clave }}']">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Resumen --}}
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-3">APOYOS OTORGADO Y SOLICITADO</h3>
                <table class="w-full text-sm border mb-4">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2">Rubro</th>
                            <th class="p-2 text-right">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="[clave, monto] of Object.entries(rubrosSeleccionados)" :key="clave">
                            <tr>
                                <td class="p-2 border-t" x-text="clave"></td>
                                <td class="p-2 border-t text-right" x-text="parseFloat(monto || 0).toFixed(2)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <div class="text-right space-y-1 text-sm">
                    <div>Monto Asignado: <span class="text-red-600 font-bold">$ <span x-text="montoAsignado.toFixed(2)"></span></span></div>
                    <div>Total capturado: <span class="text-blue-600 font-bold">$ <span x-text="total"></span></span></div>
                </div>

                {{-- Campos ocultos para enviar --}}
                <template x-for="[clave, monto] of Object.entries(rubrosSeleccionados)" :key="clave">
                    <input type="hidden" :name="'rubros[' + clave + ']'" :value="monto">
                </template>

                <div class="mt-4 text-center">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Guardar</button>
                </div>
            </div>
        </form>

        {{-- Rubros guardados previamente --}}
        @if (!empty($rubrosGuardados) && $rubrosGuardados->isNotEmpty())
            <div class="bg-white p-6 mt-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-3 text-green-700">RUBROS GUARDADOS PREVIAMENTE</h3>
                <table class="w-full text-sm border mb-4">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2">Clave</th>
                            <th class="p-2">Nombre del Rubro</th>
                            <th class="p-2">Categoría</th>
                            <th class="p-2 text-right">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rubrosGuardados ?? collect() as $clave => $solicitado)

                            @php
                                $rubro = $rubros->firstWhere('clave', $clave);
                            @endphp
                            <tr>
                                <td class="p-2 border-t">{{ $clave }}</td>
                                <td class="p-2 border-t">{{ $rubro?->nombre ?? 'No encontrado' }}</td>
                                <td class="p-2 border-t">{{ $rubro?->categoria ?? 'N/A' }}</td>
                                <td class="p-2 border-t text-right">${{ number_format($solicitado->monto, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Script básico de filtrado --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('searchInput');
            const filter = document.getElementById('categoryFilter');
            const rows = document.querySelectorAll('.rubro-row');

            function filterRows() {
                const searchTerm = input.value.toLowerCase();
                const selectedCat = filter.value;
                rows.forEach(row => {
                    const nombre = row.dataset.nombre.toLowerCase();
                    const clave = row.dataset.clave.toLowerCase();
                    const categoria = row.dataset.categoria;
                    const match = (nombre.includes(searchTerm) || clave.includes(searchTerm));
                    const categoryMatch = !selectedCat || categoria === selectedCat;
                    row.style.display = (match && categoryMatch) ? '' : 'none';
                });
            }

            input.addEventListener('input', filterRows);
            filter.addEventListener('change', filterRows);
        });
    </script>
</x-app-layout>
