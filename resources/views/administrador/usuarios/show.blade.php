<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Detalle del Usuario</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto bg-white shadow rounded p-6 space-y-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Información General</h3>
            <p><span class="font-semibold">Nombre:</span> {{ $usuario->name }}</p>
            <p><span class="font-semibold">Correo:</span> {{ $usuario->email }}</p>
            <p><span class="font-semibold">Rol:</span> {{ $usuario->rol_nombre }}</p>
            <p><span class="font-semibold">Estatus:</span>
                @if($usuario->activo)
                    <span class="text-green-600 font-semibold">Activo</span>
                @else
                    <span class="text-red-600 font-semibold">Inactivo</span>
                @endif
            </p>
            <p><span class="font-semibold">Registrado:</span> {{ $usuario->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('admin.usuarios.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">← Regresar</a>
            <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Editar</a>
        </div>
    </div>
</x-app-layout>
