<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Solicitudes Capturadas</h2>
    </x-slot>

    <div class="py-4 px-6">
        <form method="GET" class="flex items-center mb-4 space-x-3">
            <select name="anio" class="border rounded px-3 py-1">
                @for($i = now()->year; $i >= 2022; $i--)
                    <option value="{{ $i }}" {{ request('anio') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded">Filtrar</button>
            <a href="{{ route('coordinador.solicitudes.excel', ['anio' => $año]) }}" class="ml-auto bg-green-600 text-white px-4 py-1 rounded">Exportar Excel</a>
        </form>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full table-auto border border-gray-300 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">Centro Universitario</th>
                    <th class="p-2">Código</th>
                    <th class="p-2">Coordinador</th>
                    <th class="p-2">Nivel Académico</th>
                    <th class="p-2">Clave SNP</th>
                    <th class="p-2">Programa</th>
                    <th class="p-2">Total</th>
                    <th class="p-2">PDF</th>
                    <th class="p-2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($solicitudes as $solicitud)
                    <tr class="border-b">
                        <td class="p-2">{{ $solicitud->datosGenerales->centro->centro_universitario }}</td>
                        <td class="p-2">{{ $solicitud->datosGenerales->codigo }}</td>
                        <td class="p-2">{{ $solicitud->datosGenerales->nombre_coordinador }}</td>
                        <td class="p-2">{{ $solicitud->datosGenerales->nivel->nombre }}</td>
                        <td class="p-2">{{ $solicitud->datosGenerales->clave_snp }}</td>
                        <td class="p-2">{{ $solicitud->datosGenerales->programaPosgrado->nombre }}</td>
                        <td class="p-2">${{ number_format($solicitud->total, 2) }}</td>
                        <td class="p-2 text-center">
                            <a href="{{ route('usuario.solicitud.pdf', $solicitud->id) }}" target="_blank" class="text-blue-600 hover:underline">Ver PDF</a>
                        </td>
                        <td class="p-2">
                            <form method="POST" action="{{ route('coordinador.solicitudes.update', $solicitud->id) }}">
                                @csrf @method('PUT')
                                <select name="estado" class="text-sm border px-2 py-1 rounded mb-1">
                                    <option value="">-- Acción --</option>
                                    <option value="validado">✅ Validar</option>
                                    <option value="rechazado">❌ Rechazar</option>
                                </select>
                                <input name="comentario" class="text-xs w-full border rounded p-1 mt-1" placeholder="Comentario (opcional)">
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs px-2 py-1 rounded mt-1">Aplicar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-4">No hay solicitudes registradas para este año.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
