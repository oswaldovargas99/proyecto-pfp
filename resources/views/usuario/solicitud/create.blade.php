
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Nueva Solicitud</h2>
    </x-slot>

    <div class="py-6 px-4 max-w-5xl mx-auto">
        <form action="{{ route('solicitud.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-6">
            @csrf

            {{-- Éxito --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errores --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded">
                    <ul class="text-sm list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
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
                                value="{{ old('fecha_solicitud') }}" required>
                        </div>
                        <div>
                            <label class="block">Modalidad</label>
                            <select name="modalidad" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach(['Modalidad 1', 'Modalidad 2'] as $mod)
                                    <option value="{{ $mod }}" {{ old('modalidad') == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block">Objetivo</label>
                        <textarea name="objetivo" rows="3" class="w-full border rounded px-3 py-2" required>{{ old('objetivo') }}</textarea>
                    </div>
                    <div>
                        <label class="block">Justificación</label>
                        <textarea name="justificacion" rows="3" class="w-full border rounded px-3 py-2" required>{{ old('justificacion') }}</textarea>
                    </div>
                    <div>
                        <label class="block">Resultados Esperados</label>
                        <textarea name="resultados_esperados" rows="3" class="w-full border rounded px-3 py-2" required>{{ old('resultados_esperados') }}</textarea>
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
                                {{ is_array(old('temas')) && in_array($tema->id, old('temas')) ? 'checked' : '' }}
                                class="mt-1">
                            <label for="tema{{ $tema->id }}" class="text-sm">{{ $tema->nombre }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Botón --}}
            <div class="text-end">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">
                    Guardar Solicitud
                </button>
            </div>

            <!-- Botón para abrir el modal -->
            <div class="text-center mt-6">
                <button type="button" class="bg-red-600 text-white px-6 py-2 rounded shadow hover:bg-red-700" 
                    data-bs-toggle="modal" data-bs-target="#modalPDF">
                    Descargar Solicitud PDF
                </button>
            </div>
            
        </form>

            <!-- Modal PDF -->
            <div class="modal fade" id="modalPDF" tabindex="-1" aria-labelledby="modalPDFLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header bg-gray-800 text-white">
                            <h5 class="modal-title" id="modalPDFLabel">Vista previa de Solicitud en PDF</h5>
                            <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <iframe src="{{ route('solicitud.pdf', $solicitud->id ?? 1) }}" width="100%" height="600px" frameborder="0"></iframe>
                        </div>
                    </div>
                </div>
            </div>

    </div>
</x-app-layout>



