<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel del Usuario
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">
            <h3 class="text-lg font-semibold mb-4">Bienvenido, {{ Auth::user()->name }}</h3>

            <!-- Reglas de Operación PFP 2025 - Visible por defecto -->
            <div x-data="{ open: true }" class="mt-6">

                <!-- Botón para mostrar u ocultar -->
                <div class="mb-3">
                    <template x-if="open">
                        <button
                            @click="open = false"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition">
                            Ocultar Reglas de Operación
                        </button>
                        <br>
                    </template>
                    <template x-if="!open">
                        <button
                            @click="open = true"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
                            Ver Reglas de Operación
                        </button>
                    </template>
                </div>

                <!-- Panel del PDF -->
                <div x-show="open" x-transition>
                    <div class="border rounded shadow overflow-hidden">
                        <iframe
                            src="https://vicerrectoriaacademica.udg.mx/sites/default/files/2025-03/3-ROP_PCP_2025.pdf"
                            width="100%"
                            height="600"
                            class="w-full"
                            style="border: none;">
                        </iframe>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
