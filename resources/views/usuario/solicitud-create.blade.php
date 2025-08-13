<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Nueva Solicitud</h2>
    </x-slot>

    <div class="py-6 px-4 max-w-5xl mx-auto">
        <form action="{{ route('solicitud.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-6">
            @csrf

            {{-- Fecha de solicitud --}}
            <div>
                <label class="block font-medium">Fecha de Solicitud</label>
                <input type="date" name="fecha_solicitud" class="w-full border rounded px-3 py-2" required>
            </div>

            {{-- Modalidad --}}
            <div>
                <label class="block font-medium">Modalidad</label>
                <select name="modalidad" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="Modalidad 1">Modalidad 1</option>
                    <option value="Modalidad 2">Modalidad 2</option>
                </select>
            </div>

            {{-- Objetivo --}}
            <div>
                <label class="block font-medium">Objetivo</label>
                <textarea name="objetivo" class="w-full border rounded px-3 py-2" rows="3" required></textarea>
            </div>

            {{-- Justificación --}}
            <div>
                <label class="block font-medium">Justificación</label>
                <textarea name="justificacion" class="w-full border rounded px-3 py-2" rows="3" required></textarea>
            </div>

            {{-- Resultados Esperados --}}
            <div>
                <label class="block font-medium">Resultados Esperados</label>
                <textarea name="resultados_esperados" class="w-full border rounded px-3 py-2" rows="3" required></textarea>
            </div>

            {{-- Lista de Temas --}}
            <div>
                <label class="block font-medium mb-2">Temas de Apoyo Solicitado</label>
                @php
                    $temas = [
                        'Publicaciones y presentación de ponencias en congresos en coautoría profesores y alumnos del posgrado correspondiente.',
                        'Incorporación de alumnos en proyectos de investigación liderados por profesores del posgrado correspondiente.',
                        'Acciones para contar con suficientes solicitudes de ingreso que permita alcanzar la matrícula necesaria para la apertura del programa de posgrado.',
                        'Desarrollo de actividades de retribución social.',
                        'Incremento de la eficiencia terminal.',
                        'Vinculación con otras instituciones de educación y de otros sectores (social, económico, ambiental, gubernamental, salud, etcétera).',
                        'Movilidad de profesores y alumnos, así como acciones de internacionalización del currículo con instituciones nacionales e internacionales.',
                        'Desarrollo capacidades tecnológicas, operativas y/o de formación para la implementación de modelos híbridos de enseñanza.',
                        'Mejora del diseño curricular poniendo énfasis en la justificación y pertinencia científica y social del programa.',
                        'Seguimiento de egresados basados en la interacción continua y la formación de redes de cooperación y acción.'
                    ];
                @endphp

                <div class="grid gap-2">
                    @foreach ($temas as $i => $tema)
                        <label class="flex items-start space-x-2">
                            <input type="checkbox" name="temas[]" value="{{ $tema }}" class="mt-1">
                            <span>{{ $tema }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Botón Guardar --}}
            <div class="text-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
                    Guardar Solicitud
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
