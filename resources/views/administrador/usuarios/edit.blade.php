<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Editar Usuario</h2>
    </x-slot>

    <div class="py-4">
        <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST" class="space-y-4 max-w-xl mx-auto">
            @csrf
            @method('PUT')
            @include('administrador.usuarios.form')
        </form>
    </div>
</x-app-layout>
