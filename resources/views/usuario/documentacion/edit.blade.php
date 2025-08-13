<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Editar Documentación</h2>
    </x-slot>

    <div class="py-6 px-4 max-w-4xl mx-auto">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded border border-green-400 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @php
            $documentos = [
                'acta_junta' => 'Acta de la Junta Académica',
                'carta_no_adeudo' => 'Carta de no adeudo',
                'p3e' => 'P3e',
                'solicitud_firmado' => 'Solicitud Firmado',
                'informe_firmado' => 'Informe Firmado',
            ];
        @endphp

        @foreach ($documentos as $campo => $label)
            <div class="bg-white rounded shadow p-4 mb-6" x-data="{ editar: false }">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold">{{ $label }}</h3>
                    <button @click="editar = !editar" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                        <span x-show="!editar">Editar</span>
                        <span x-show="editar">Cancelar</span>
                    </button>
                </div>

                {{-- Vista previa --}}
                @if ($documentacion && $documentacion->$campo && Storage::disk('public')->exists($documentacion->$campo))
                    <iframe src="{{ asset('storage/' . $documentacion->$campo) }}" class="w-full h-32 border mb-2"></iframe>
                    <p class="text-sm text-gray-600 truncate mb-2">Archivo: {{ basename($documentacion->$campo) }}</p>
                @endif

                {{-- Formulario para actualizar documento individual --}}
                <form action="{{ route('documentacion.update', ['campo' => $campo]) }}" method="POST" enctype="multipart/form-data" x-show="editar">
                    @csrf
                    @method('PUT')

                    <input type="file" name="{{ $campo }}" accept="application/pdf" class="w-full border px-3 py-2 rounded mb-2" required>

                    <div class="text-end">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                            Guardar {{ $label }}
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</x-app-layout>
