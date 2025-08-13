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
            pagina: 1,
            porPagina: 5,
            montoAsignado: 105000,
            toastVisible: false,
            toastMessage: '',
            abrirModal(clave) {
                this.mostrarToast('Editar: ' + clave);
            },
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
            get rubrosFiltrados() {
                return Object.entries(this.rubrosInfo).map(([clave, datos]) => ({
                    clave,
                    nombre: datos.nombre,
                    categoria: datos.categoria
                }));
            },
            init() {
                @if (session('success'))
                    this.mostrarToast(@js(session('success')));
                @endif
            }
         }"
         x-init="init()">

        <form action="{{ route('rubros.store') }}" method="POST" @submit.prevent="validarYEnviar">
            @csrf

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
                            <th class="p-2">Nombre</th>
                            <th class="p-2">Categoría</th>
                            <th class="p-2 text-right">Monto</th>
                            <th class="p-2 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(rubro, index) in rubrosFiltrados" :key="rubro.clave">
                            <tr x-show="index >= (pagina - 1) * porPagina && index < pagina * porPagina">
                                <td class="p-2" x-text="rubro.clave"></td>
                                <td class="p-2" x-text="rubro.nombre"></td>
                                <td class="p-2" x-text="rubro.categoria"></td>
                                <td class="p-2 text-right">
                                    <input type="number" min="0" step="0.01" class="border rounded px-2 py-1 w-24 text-right"
                                           x-model="rubrosSeleccionados[rubro.clave]">
                                </td>
                                <td class="p-2 text-right space-x-2">
                                    <button type="button" @click="abrirModal(rubro.clave)" class="text-blue-600 hover:underline">Editar</button>
                                    <form :action="'/rubros/' + rubro.clave" method="POST" class="inline-block"
                                          @submit.prevent="confirm('¿Eliminar este rubro?') && $event.target.submit()">
                                        <input type='hidden' name='_token' value='{{ csrf_token() }}'>
                                        <input type='hidden' name='_method' value='DELETE'>
                                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <div class="flex justify-between items-center mt-4 text-sm">
                    <div>
                        Página <span x-text="pagina"></span> de 
                        <span x-text="Math.ceil(rubrosFiltrados.length / porPagina)"></span>
                    </div>
                    <div class="space-x-2">
                        <button @click="pagina = Math.max(pagina - 1, 1)"
                                class="px-2 py-1 border rounded hover:bg-gray-100">Anterior</button>
                        <button @click="pagina = Math.min(pagina + 1, Math.ceil(rubrosFiltrados.length / porPagina))"
                                class="px-2 py-1 border rounded hover:bg-gray-100">Siguiente</button>
                    </div>
                </div>
            </div>

            <div class="text-right text-sm mt-2 space-y-1">
                <div>Monto Asignado: <span class="text-red-600 font-bold">$ <span x-text="montoAsignado.toFixed(2)"></span></span></div>
                <div>Total capturado: <span class="text-blue-600 font-bold">$ <span x-text="total"></span></span></div>
                <div x-show="parseFloat(total) > montoAsignado" class="text-red-600 font-semibold">
                    El total capturado excede el monto asignado.
                </div>
            </div>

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
        </form>

        <div x-show="toastVisible"
             x-transition
             x-cloak
             class="fixed bottom-6 right-6 bg-green-600 text-white px-4 py-2 rounded shadow z-50"
             x-text="toastMessage">
        </div>
    </div>
</x-app-layout>