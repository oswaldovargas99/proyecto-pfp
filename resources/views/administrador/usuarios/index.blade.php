<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Usuarios del Sistema') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Listado de Usuarios</h3>
                <a href="{{ route('admin.usuarios.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    + Nuevo Usuario
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <table class="w-full text-sm text-left text-gray-700 border">
                <thead class="text-xs bg-gray-100 uppercase border-b">
                    <tr>
                        <th class="px-3 py-2">#</th>
                        <th class="px-3 py-2">Nombre</th>
                        <th class="px-3 py-2">Correo</th>
                        <th class="px-3 py-2">Rol</th>
                        <th class="px-3 py-2">Estatus</th>
                        <th class="px-4 py-2 text-center text-sm font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $index => $usuario)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-3 py-2">{{ $index + 1 }}</td>
                            <td class="px-3 py-2">{{ $usuario->name }}</td>
                            <td class="px-3 py-2">{{ $usuario->email }}</td>
                            <td class="px-3 py-2">{{ $usuario->rol_nombre }}</td>
                            <td class="px-3 py-2">
                                @if($usuario->activo)
                                    <span class="text-green-600 font-semibold">Activo</span>
                                @else
                                    <span class="text-red-600 font-semibold">Inactivo</span>
                                @endif
                            </td>

                            <td class="px-4 py-2 text-center text-sm">
                                <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.usuarios.show', $usuario) }}" class="bg-gray-600 text-white px-3 py-1 rounded hover:bg-gray-700">Ver</a>
                                <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Editar</a>
                                <form action="{{ route('admin.usuarios.destroy', $usuario) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Eliminar este usuario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No hay usuarios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pie de tabla también ajustado a 26 cm para coincidir visualmente -->
            <div class="mt-4">
                {{ $usuarios->links() }}
            </div>


        </div>
    </div>
</div>
</x-app-layout>
