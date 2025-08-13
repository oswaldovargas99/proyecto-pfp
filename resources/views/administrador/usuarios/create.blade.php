<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Crear Usuario</h2>
    </x-slot>

    <div class="py-4">
        <form action="{{ route('admin.usuarios.store') }}" method="POST" class="space-y-4 max-w-xl mx-auto">
            @csrf
            @include('administrador.usuarios.form', ['usuario' => null])
        </form>
    </div>
</x-app-layout>
