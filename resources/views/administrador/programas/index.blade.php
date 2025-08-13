
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            {{ __('Programas de Posgrado') }}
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

        <div class="mb-4 text-right">
            <a href="{{ route('admin.programas.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Nuevo Programa
            </a>
        </div>

        <div class="overflow-x-auto bg-white shadow rounded">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2">Clave</th>
                        <th class="px-4 py-2">Nombre</th>
                        <th class="px-4 py-2">Coordinador</th>
                        <th class="px-4 py-2">Centro Universitario</th>
                        <th class="px-4 py-2">Estatus</th>
                        <th class="px-4 py-2 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programas as $index => $programa)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $index + 1 }}</td>
                            <td class="px-4 py-2">{{ $programa->clave_posgrado }}</td>
                            <td class="px-4 py-2">{{ $programa->nombre_posgrado }}</td>
                            <td class="px-4 py-2">{{ $programa->coordinador_posgrado }}</td>
                            <td class="px-4 py-2">{{ $programa->centro->siglas ?? "Sin asignar" }}</td>
                            <td class="px-4 py-2">
                                <span class="{{ $programa->estatus === 'Activo' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold' }}">
                                     {{ $programa->estatus }}
                                    </span>
                            </td>
                            <td class="px-4 py-2 text-center space-x-2">
                                <a href="{{ route('admin.programas.show', $programa->id) }}" class="bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600">Ver</a>
                                <a href="{{ route('admin.programas.edit', $programa->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Editar</a>
                                <form action="{{ route('admin.programas.destroy', $programa->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de eliminar este programa?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-500 py-6">No hay programas registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $programas->links() }}
        </div>
    </div>
</x-app-layout>
