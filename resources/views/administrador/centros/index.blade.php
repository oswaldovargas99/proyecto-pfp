<!-- resources/views/administrador/centros/index.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Centros Universitarios') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Alertas de estado con colores diferenciados -->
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

            <!-- Botón fuera del card pero alineado al borde y más cercano a la tabla -->
            <div class="mx-auto" style="width: 27cm">
                <div class="flex justify-end px-4 pt-0 mb-4"> <!-- 🔁 pt-0 elimina espacio arriba, mb-2 reduce espacio hacia abajo -->
                    <a href="{{ route('admin.centros.create') }}"
                    class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">
                        + Nuevo Centro
                    </a>
                </div>
            </div>
            
            <!-- Tabla centrada con ancho fijo de 26 cm, alineada como en "Otros Rubros" y ajustada para mayor espacio -->
            <div class="bg-white rounded shadow mx-auto" style="width: 26cm"> <!-- 🔄 Ancho ajustado de 22.5 cm a 26 cm -->
                <table class="min-w-full">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-semibold">#</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Siglas</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Centro Universitario</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Responsable</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Tipo de Centro</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold">Teléfonos</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($centros as $centro)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm">{{ $loop->iteration + ($centros->firstItem() - 1) }}</td> <!-- Número consecutivo considerando paginación -->
                                <td class="px-4 py-2 text-sm">{{ $centro->siglas }}</td>
                                <td class="px-4 py-2 text-sm">{{ $centro->centro_universitario }}</td>
                                <td class="px-4 py-2 text-sm">{{ $centro->nombre_rector }}</td>
                                <td class="px-4 py-2 text-sm">{{ $centro->tipo_centro_universitario }}</td>
                                <td class="px-4 py-2 text-sm">{{ $centro->telefonos }}</td>
                                <td class="px-4 py-2 text-center text-sm">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.centros.show', $centro) }}" class="bg-gray-200 text-gray-800 px-3 py-1 rounded hover:bg-gray-300">Ver</a>
                                        <a href="{{ route('admin.centros.edit', $centro) }}" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Editar</a>
                                        <form action="{{ route('admin.centros.destroy', $centro) }}" method="POST" onsubmit="return confirm('Confirma eliminar este centro?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pie de tabla también ajustado a 26 cm para coincidir visualmente -->
            <div class="mt-4">
                {{ $centros->links() }}
            </div>

            </div>
        </div>
    </div>
</x-app-layout>