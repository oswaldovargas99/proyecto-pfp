
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Editar Programa de Posgrado
        </h2>
    </x-slot>

    <div class="py-6 px-4 max-w-4xl mx-auto">
        <div class="bg-white shadow rounded p-6">
            <form action="{{ route('admin.programas.update', $programa->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('administrador.programas.form', ['centros' => $centros, 'niveles' => $niveles])
            </form>
        </div>
    </div>
</x-app-layout>
