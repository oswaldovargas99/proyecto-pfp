<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Editar Datos Generales</h2>
    </x-slot>

    <div class="py-6 px-4" x-data="{ open1: true, open2: false, open3: false, editando: false }">


        <form id="formulario-edicion" action="{{ route('datos-generales.update', $datos->id) }}" method="POST"
              class="max-w-5xl mx-auto bg-white p-6 rounded shadow space-y-6">
            @csrf
            @method('PUT')


        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded border border-green-400 mb-6">
                {{ session('success') }}
            </div>
        @endif


            {{-- SECCIÓN 1: Datos del Posgrado --}}
            <div class="border rounded shadow">
                <button type="button" @click="open1 = !open1" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
                    Datos del Posgrado
                </button>
                <div x-show="open1" class="p-4 space-y-4" x-transition>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach([
                            ['centro_universitario', 'Centro Universitario', $centros, 'centro_universitario'],
                            ['nombre_posgrado', 'Nombre del Posgrado', $programas, 'nombre_posgrado'],
                            ['nivel_academico', 'Nivel Académico', $niveles_academicos, 'nivel_academico'],
                            ['orientacion', 'Orientación', $orientaciones, 'orientacion'],
                            ['modalidad', 'Modalidad', $modalidades, 'modalidad']
                        ] as [$name, $label, $items, $field])
                            <div>
                                <label class="block">{{ $label }}</label>
                                <select name="{{ $name }}" x-bind:disabled="!editando" class="w-full border rounded px-3 py-2" required>
                                    <option value="">-- Seleccionar --</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}" {{ $datos->$name == $item->id ? 'selected' : '' }}>
                                            {{ $item->$field }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- SECCIÓN 2: Datos del Coordinador --}}
            <div class="border rounded shadow">
                <button type="button" @click="open2 = !open2" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
                    Datos del Coordinador
                </button>
                <div x-show="open2" class="p-4 grid sm:grid-cols-2 gap-4" x-transition>
                    @foreach([
                        ['codigo', 'Código'], ['clave_snp', 'Clave SNP'], ['nombre_coordinador', 'Nombre del Coordinador'],
                        ['correo_institucional', 'Correo Institucional'], ['correo_alternativo', 'Correo Alternativo'],
                        ['telefono', 'Teléfono'], ['extension', 'Extensión'], ['celular', 'Celular']
                    ] as [$name, $label])
                        <div>
                            <label class="block">{{ $label }}</label>
                            <input type="{{ str_contains($name, 'correo') ? 'email' : 'text' }}"
                                   name="{{ $name }}"
                                   x-bind:disabled="!editando"
                                   value="{{ old($name, $datos->$name) }}"
                                   class="w-full border rounded px-3 py-2"
                                   {{ !in_array($name, ['correo_alternativo', 'extension']) ? 'required' : '' }}>
                        </div>
                    @endforeach

                    {{-- Nivel Estudios del Coordinador --}}
                    <div>
                        <label class="block">Nivel Estudios</label>
                        <select name="nivel_estudio" class="w-full border rounded px-3 py-2" required x-bind:disabled="!editando">
                            <option value="">-- Seleccionar --</option>
                            @foreach ($niveles_estudios as $nivel)
                                <option value="{{ $nivel->id }}" {{ $datos->nivel_estudio == $nivel->id ? 'selected' : '' }}>
                                    {{ $nivel->nivel_estudios }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- SECCIÓN 3: Datos del Asistente --}}
            <div class="border rounded shadow">
                <button type="button" @click="open3 = !open3" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
                    Datos del Asistente
                </button>
                <div x-show="open3" class="p-4 grid sm:grid-cols-2 gap-4" x-transition>
                    @foreach([
                        ['nombre_asistente', 'Nombre del Asistente'], ['correo_asistente', 'Correo del Asistente'],
                        ['telefono_asistente', 'Teléfono'], ['extension_asistente', 'Extensión'], ['celular_asistente', 'Celular']
                    ] as [$name, $label])
                        <div>
                            <label class="block">{{ $label }}</label>
                            <input type="{{ str_contains($name, 'correo') ? 'email' : 'text' }}"
                                   name="{{ $name }}"
                                   x-bind:disabled="!editando"
                                   value="{{ old($name, $datos->$name) }}"
                                   class="w-full border rounded px-3 py-2"
                                   {{ str_contains($name, 'extension') ? '' : 'required' }}>
                        </div>
                    @endforeach
                </div>
            </div>


        {{-- Botones de control edición --}}
        <div class="text-right mb-4 space-x-2">
            <template x-if="!editando">
                <button type="button" @click="editando = true"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                    Editar
                </button>
            </template>

            <template x-if="editando">
                <div class="inline-flex gap-2">
                    <button type="submit" form="formulario-edicion"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                        Guardar
                    </button>
                    <button type="button" @click="editando = false"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">
                        Cancelar
                    </button>
                </div>
            </template>
        </div>

        </form>
    </div>
</x-app-layout>
