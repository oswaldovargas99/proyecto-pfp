<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Rubros') }}
        </h2>
    </x-slot>

    <div class="py-6 px-4 max-w-7xl mx-auto"
         x-data="{
            rubrosSeleccionados: @js(($rubrosGuardados ?? collect())->mapWithKeys(fn($r) => [$r->clave_rubro => $r->monto])),
            rubrosInfo: @js($rubros->mapWithKeys(fn($r) => [$r->clave => ['nombre' => $r->nombre, 'categoria' => $r->categoria]])),
            montoAsignado: 105000,
            toastVisible: false,
            toastMessage: '',
            get total() {
                return Object.values(this.rubrosSeleccionados).reduce((a, b) => parseFloat(a) + parseFloat(b || 0), 0).toFixed(2);
            },
            mostrarToast(mensaje) {
                this.toastMessage = mensaje;
                this.toastVisible = true;
                setTimeout(() => this.toastVisible = false, 3000);
            },
            validarYEnviar(event) {
                let error = false;
                for (let [clave, monto] of Object.entries(this.rubrosSeleccionados)) {
                    if (!monto || parseFloat(monto) <= 0) {
                        error = true;
                        break;
                    }
                }

                if (error) {
                    this.mostrarToast('Por favor, asegúrate de ingresar montos válidos en todos los rubros.');
                    return;
                }

                if (parseFloat(this.total) > this.montoAsignado) {
                    this.mostrarToast('El total capturado excede el monto asignado.');
                    return;
                }

                event.target.submit();
            },
            init() {
                @if (session('success'))
                    this.mostrarToast(@js(session('success')));
                @endif
            }
         }"
         x-init="init()">

        {{-- Formulario --}}
        <form action="{{ route('rubros.store') }}" method="POST" @submit.prevent="validarYEnviar">
            @csrf

            {{-- Tabla de Rubros --}}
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

            {{-- Resumen dinámico --}}
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-3">RUBROS</h3>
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
                        <template x-for="[clave, monto] of Object.entries(rubrosSeleccionados)" :key="clave">
                            <tr>
                                <td class="p-2 border-t" x-text="clave"></td>
                                <td class="p-2 border-t" x-text="rubrosInfo[clave]?.nombre ?? ''"></td>
                                <td class="p-2 border-t" x-text="rubrosInfo[clave]?.categoria ?? ''"></td>
                                <td class="p-2 border-t text-right" x-text="parseFloat(monto || 0).toFixed(2)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <div class="text-right text-sm mt-2 space-y-1">
                    <div>Monto Asignado: <span class="text-red-600 font-bold">$ <span x-text="montoAsignado.toFixed(2)"></span></span></div>
                    <div>Total capturado: <span class="text-blue-600 font-bold">$ <span x-text="total"></span></span></div>
                    <div x-show="parseFloat(total) > montoAsignado" class="text-red-600 font-semibold">
                        El total capturado excede el monto asignado.
                    </div>
                </div>

                {{-- Campos ocultos --}}
                <template x-for="[clave, monto] of Object.entries(rubrosSeleccionados)" :key="clave">
                    <input type="hidden" :name="'rubros[' + clave + ']'" :value="monto">
                </template>

                <div class="mt-4 text-center">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 disabled:opacity-50"
                            :disabled="parseFloat(total) > montoAsignado">
                        Guardar
                    </button>
                </div>
            </div>
        </form>

        <!-- TOAST -->
        <div x-show="toastVisible"
             x-transition
             x-cloak
             class="fixed bottom-6 right-6 bg-green-600 text-white px-4 py-2 rounded shadow z-50"
             x-text="toastMessage">
        </div>
    </div>

    {{-- Script de filtrado --}}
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