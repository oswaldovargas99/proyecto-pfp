<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Editar Solicitud</h2>
    </x-slot>

    <div class="py-6 px-4 max-w-5xl mx-auto">
        <form action="{{ route('solicitud.update', $solicitud->id) }}" method="POST" class="bg-white p-6 rounded shadow space-y-6">
            @csrf
            @method('PUT')

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Bloque: Información de la Solicitud --}}
            <div class="border rounded shadow" x-data="{ open: true }">
                <button type="button" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold" @click="open = !open">
                    Información de la Solicitud
                </button>
                <div x-show="open" class="p-4 space-y-4" x-transition>

                    {{-- Código --}}
                    <div>
                        <label class="block">Código</label>
                        <input type="text" class="w-full border rounded px-3 py-2 bg-gray-100" value="{{ $codigo }}" disabled>
                    </div>

                    {{-- Nombre del Coordinador --}}
                    <div>
                        <label class="block">Nombre del Coordinador</label>
                        <input type="text" class="w-full border rounded px-3 py-2 bg-gray-100" value="{{ $nombre_coordinador }}" disabled>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block">Fecha de Solicitud</label>
                            <input type="date" name="fecha_solicitud" class="w-full border rounded px-3 py-2"
                                value="{{ $solicitud->fecha_solicitud }}" required>
                        </div>
                        <div>
                            <label class="block">Modalidad</label>
                            <select name="modalidad" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach(['Modalidad 1', 'Modalidad 2'] as $mod)
                                    <option value="{{ $mod }}" {{ $solicitud->modalidad == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block">Objetivo</label>
                        <textarea name="objetivo" rows="3" class="w-full border rounded px-3 py-2" required>{{ $solicitud->objetivo }}</textarea>
                    </div>
                    <div>
                        <label class="block">Justificación</label>
                        <textarea name="justificacion" rows="3" class="w-full border rounded px-3 py-2" required>{{ $solicitud->justificacion }}</textarea>
                    </div>
                    <div>
                        <label class="block">Resultados Esperados</label>
                        <textarea name="resultados_esperados" rows="3" class="w-full border rounded px-3 py-2" required>{{ $solicitud->resultados_esperados }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Bloque: Temas Seleccionados --}}
            <div class="border rounded shadow" x-data="{ open: true }">
                <button type="button" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold" @click="open = !open">
                    Temas Seleccionados
                </button>
                <div x-show="open" class="p-4 space-y-2" x-transition>
                    @foreach ($temas as $tema)
                        <div class="flex items-start gap-2">
                            <input type="checkbox" name="temas[]" value="{{ $tema->id }}" id="tema{{ $tema->id }}"
                                {{ in_array($tema->id, $temasSeleccionados) ? 'checked' : '' }} class="mt-1">
                            <label for="tema{{ $tema->id }}" class="text-sm">{{ $tema->nombre }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Botones alineados --}}
            <div class="flex justify-between items-center mt-6">
                <!-- Botón Guardar -->
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">
                    Guardar Cambios
                </button>

                <!-- Botón para abrir el PDF en otra ventana -->
                <a href="{{ route('solicitud.pdf', $solicitud->id) }}"
                   target="_blank"
                   class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded shadow">
                    Descargar Solicitud PDF
                </a>
            </div>

        </form>
    </div>
</x-app-layout>
