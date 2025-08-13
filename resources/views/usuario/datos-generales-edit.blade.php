<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Editar Datos Generales</h2>
    </x-slot>

    <div class="py-6 px-4" x-data="{ edit1: false, edit2: false, edit3: false }">
        <form action="{{ route('datos-generales.update', $datos->id) }}" method="POST" class="max-w-5xl mx-auto bg-white p-6 rounded shadow space-y-6">
            @csrf
            @method('PUT')

            {{-- SECCIÓN 1: Datos del Posgrado --}}
            <div class="border rounded shadow" x-data="{ open: true }">
                <button type="button" @click="open = !open" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
                    Datos del Posgrado
                </button>
                <div x-show="open" class="p-4 space-y-4" x-transition>

                {{-- ALERT MENSAJE ACTUALIZADO --}}
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                 </div>
                @endif

                    <div class="grid sm:grid-cols-2 gap-4">
                        {{-- Clave SNP --}}
                        <div>
                            <label class="block">Clave SNP</label>
                            <input type="text" name="clave_snp" class="w-full border rounded px-3 py-2" :disabled="!edit1" value="{{ $datos->clave_snp }}" required>
                        </div>
                        {{-- Nombre del Posgrado --}}
                        <div>
                            <label class="block">Nombre del Posgrado</label>
                            <input type="text" name="nombre_posgrado" class="w-full border rounded px-3 py-2" :disabled="!edit1" value="{{ $datos->nombre_posgrado }}" required>
                        </div>
                        {{-- Centro Universitario --}}
                        <div>
                            <label class="block">Centro Universitario</label>
                            <select name="centro_universitario" class="w-full border rounded px-3 py-2" :disabled="!edit1" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach(['CUCEI','CUCEA','CUCS','CUCSH','CUALTOS'] as $cu)
                                    <option value="{{ $cu }}" {{ $datos->centro_universitario == $cu ? 'selected' : '' }}>{{ $cu }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Nivel Académico --}}
                        <div>
                            <label class="block">Nivel Académico</label>
                            <select name="nivel_academico" class="w-full border rounded px-3 py-2" :disabled="!edit1" required>
                                @foreach(['Maestría','Especialidad','Doctorado'] as $nivel)
                                    <option value="{{ $nivel }}" {{ $datos->nivel_academico == $nivel ? 'selected' : '' }}>{{ $nivel }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Orientación --}}
                        <div>
                            <label class="block">Orientación</label>
                            <select name="orientacion" class="w-full border rounded px-3 py-2" :disabled="!edit1" required>
                                @foreach(['Investigación','Especializante'] as $ori)
                                    <option value="{{ $ori }}" {{ $datos->orientacion == $ori ? 'selected' : '' }}>{{ $ori }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Modalidad --}}
                        <div>
                            <label class="block">Modalidad</label>
                            <select name="modalidad" class="w-full border rounded px-3 py-2" :disabled="!edit1" required>
                                @foreach(['Escolarizada','A Distancia','SemiEscolarizada'] as $mod)
                                    <option value="{{ $mod }}" {{ $datos->modalidad == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="text-end pt-4" x-show="!edit1">
                        <button type="button" @click="edit1 = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                            Editar
                        </button>
                    </div>
                    <div class="text-end pt-4 space-x-2" x-show="edit1">
                        <button type="submit" @click.prevent="$el.closest('form').querySelectorAll('select, input').forEach(el => el.removeAttribute('disabled')); $el.closest('form').submit();" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                            Guardar
                        </button>
                        <button type="button" @click="edit1 = false" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded shadow">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>

            {{-- SECCIÓN 2: Datos del Coordinador --}}
<div class="border rounded shadow" x-data="{ open: true }">
    <button type="button" @click="open = !open" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
        Datos del Coordinador
    </button>
    <div x-show="open" class="p-4 grid sm:grid-cols-2 gap-4" x-transition>

        {{-- ALERT MENSAJE ACTUALIZADO --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 col-span-2">
                {{ session('success') }}
            </div>
        @endif

        <div>
            <label class="block">Código</label>
            <input type="text" name="codigo" class="w-full border rounded px-3 py-2" :disabled="!edit2" value="{{ $datos->codigo }}" required>
        </div>
        <div>
            <label class="block">Nombre del Coordinador</label>
            <input type="text" name="nombre_coordinador" class="w-full border rounded px-3 py-2" :disabled="!edit2" value="{{ $datos->nombre_coordinador }}" required>
        </div>
        <div>
            <label class="block">Correo Institucional</label>
            <input type="email" name="correo_institucional" class="w-full border rounded px-3 py-2" :disabled="!edit2" value="{{ $datos->correo_institucional }}" required>
        </div>
        <div>
            <label class="block">Correo Alternativo</label>
            <input type="email" name="correo_alternativo" class="w-full border rounded px-3 py-2" :disabled="!edit2" value="{{ $datos->correo_alternativo }}">
        </div>
        <div>
            <label class="block">Teléfono</label>
            <input type="text" name="telefono" class="w-full border rounded px-3 py-2" :disabled="!edit2" value="{{ $datos->telefono }}" required>
        </div>
        <div>
            <label class="block">Extensión</label>
            <input type="text" name="extension" class="w-full border rounded px-3 py-2" :disabled="!edit2" value="{{ $datos->extension }}">
        </div>
        <div>
            <label class="block">Celular</label>
            <input type="text" name="celular" class="w-full border rounded px-3 py-2" :disabled="!edit2" value="{{ $datos->celular }}" required>
        </div>

        <div class="text-end pt-4 col-span-2" x-show="!edit2">
            <button type="button" @click="edit2 = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                Editar
            </button>
        </div>
        <div class="text-end pt-4 col-span-2 space-x-2" x-show="edit2">
            <button type="submit" @click.prevent="$el.closest('form').querySelectorAll('select, input').forEach(el => el.removeAttribute('disabled')); $el.closest('form').submit();" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                Guardar
            </button>
            <button type="button" @click="edit2 = false" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded shadow">
                Cancelar
            </button>
        </div>
    </div>
</div>


           {{-- SECCIÓN 3: Datos del Asistente --}}
<div class="border rounded shadow" x-data="{ open: true }">
    <button type="button" @click="open = !open" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
        Datos del Asistente
    </button>
    <div x-show="open" class="p-4 grid sm:grid-cols-2 gap-4" x-transition>

        {{-- ALERT MENSAJE ACTUALIZADO --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 col-span-2">
                {{ session('success') }}
            </div>
        @endif

        <div>
            <label class="block">Nombre del Asistente</label>
            <input type="text" name="nombre_asistente" class="w-full border rounded px-3 py-2" :disabled="!edit3" value="{{ $datos->nombre_asistente }}" required>
        </div>
        <div>
            <label class="block">Correo del Asistente</label>
            <input type="email" name="correo_asistente" class="w-full border rounded px-3 py-2" :disabled="!edit3" value="{{ $datos->correo_asistente }}" required>
        </div>
        <div>
            <label class="block">Teléfono</label>
            <input type="text" name="telefono_asistente" class="w-full border rounded px-3 py-2" :disabled="!edit3" value="{{ $datos->telefono_asistente }}" required>
        </div>
        <div>
            <label class="block">Extensión</label>
            <input type="text" name="extension_asistente" class="w-full border rounded px-3 py-2" :disabled="!edit3" value="{{ $datos->extension_asistente }}">
        </div>
        <div>
            <label class="block">Celular</label>
            <input type="text" name="celular_asistente" class="w-full border rounded px-3 py-2" :disabled="!edit3" value="{{ $datos->celular_asistente }}" required>
        </div>

        <div class="text-end pt-4 col-span-2" x-show="!edit3">
            <button type="button" @click="edit3 = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                Editar
            </button>
        </div>
        <div class="text-end pt-4 col-span-2 space-x-2" x-show="edit3">
            <button type="submit" @click.prevent="$el.closest('form').querySelectorAll('select, input').forEach(el => el.removeAttribute('disabled')); $el.closest('form').submit();" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                Guardar
            </button>
            <button type="button" @click="edit3 = false" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded shadow">
                Cancelar
            </button>
        </div>
    </div>
</div>

</x-app-layout>
