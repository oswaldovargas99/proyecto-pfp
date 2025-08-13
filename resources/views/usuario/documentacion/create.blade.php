<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Adjuntar Documentación</h2>
    </x-slot>

    <div class="py-6 px-4 max-w-5xl mx-auto">
        @if (session('success'))
            <div id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    document.getElementById('success-alert').style.display = 'none';
                }, 4000);
            </script>
        @endif

        <div class="bg-white border rounded shadow p-6">
            <form action="{{ route('documentacion.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div x-data="{ open: true }">
                    <button type="button" @click="open = !open" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold rounded">
                        Documentos
                    </button>
                    <div x-show="open" class="space-y-4 pt-4" x-transition>
                        @php
                            $documentos = [
                                'acta_junta' => 'Acta de la Junta Académica',
                                'carta_no_adeudo' => 'Carta de no adeudo',
                                'p3e' => 'P3e',
                                'solicitud_firmado' => 'Solicitud Firmado',
                                'informe_firmado' => 'Informe Firmado',
                            ];
                        @endphp

                        @foreach($documentos as $field => $label)
                            <div class="border rounded p-3 bg-white">
                                <label class="block font-semibold mb-2">{{ $label }}</label>

                                @if ($documentacion && $documentacion->$field)
                                    <div class="flex items-center space-x-4">
                                        <button type="button" onclick="openModal('{{ Storage::url($documentacion->$field) }}')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded shadow">
                                            Ver Documento
                                        </button>
                                        <button type="button" onclick="toggleInput('{{ $field }}')" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded shadow">
                                            Cambiar
                                        </button>
                                    </div>
                                    <div id="input-{{ $field }}" class="mt-2 hidden">
                                        <input type="file" name="{{ $field }}" accept="application/pdf" class="w-full border rounded px-3 py-2">
                                    </div>
                                @else
                                    <input type="file" name="{{ $field }}" accept="application/pdf" class="w-full border rounded px-3 py-2">
                                @endif
                            </div>
                        @endforeach

                        <div class="text-end pt-4">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">
                                Guardar Documentos
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal --}}
    <div id="modal-doc" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded shadow max-w-3xl w-full p-4 relative">
            <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-700 hover:text-black">&times;</button>
            <iframe id="doc-frame" src="" class="w-full h-[80vh]" frameborder="0"></iframe>
        </div>
    </div>

    <script>
        function openModal(url) {
            document.getElementById('doc-frame').src = url;
            document.getElementById('modal-doc').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal-doc').classList.add('hidden');
            document.getElementById('doc-frame').src = '';
        }

        function toggleInput(field) {
            const el = document.getElementById('input-' + field);
            el.classList.toggle('hidden');
        }
    </script>
</x-app-layout>
