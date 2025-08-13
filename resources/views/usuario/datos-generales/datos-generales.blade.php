<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Formulario de Datos Generales</h2>
    </x-slot>

    <div class="py-6 px-4" x-data="{ open1: true, open2: false, open3: false }">
        <form action="{{ route('datos-generales.store') }}" method="POST" class="max-w-5xl mx-auto bg-white p-6 rounded shadow space-y-6">
            @csrf

            {{-- SECCIÓN 1: Datos del Posgrado --}}
            <div class="border rounded shadow">
                <button type="button" @click="open1 = !open1" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold">
                    Datos del Posgrado
                </button>
                <div x-show="open1" class="p-4 space-y-4" x-transition>
                    <div class="grid sm:grid-cols-2 gap-4">
                        {{-- Centro Universitario --}}
                        <div>
                            <label class="block">Centro Universitario</label>
                            <select name="centro_universitario" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach ($centros as $centro)
                                    <option value="{{ $centro->id }}" {{ old('centro_universitario') == $centro->id ? 'selected' : '' }}>{{ $centro->centro_universitario}}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nombre del Posgrado --}}
                        <div>
                            <label class="block">Nombre del Posgrado</label>
                            <select name="nombre_posgrado" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach ($programas as $programa)
                                    <option value="{{ $programa->id }}" {{ old('nombre_posgrado') == $programa->id ? 'selected' : '' }}>{{ $programa->nombre_posgrado}}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nivel Académico --}}
                        <div>
                            <label class="block">Nivel Académico</label>
                            <select name="nivel_academico" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach ($niveles_academicos as $nivel)
                                    <option value="{{ $nivel->id }}" {{ old('nivel_academico') == $nivel->id ? 'selected' : '' }}>{{ $nivel->nivel_academico}}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Orientación --}}
                        <div>
                            <label class="block">Orientación</label>
                            <select name="orientacion" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach ($orientaciones as $ori)
                                    <option value="{{ $ori->id }}" {{ old('orientacion') == $ori->id ? 'selected' : '' }}>{{ $ori->orientacion }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Modalidad --}}
                        <div>
                            <label class="block">Modalidad</label>
                            <select name="modalidad" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach ($modalidades as $mod)
                                    <option value="{{ $mod->id }}" {{ old('modalidad') == $mod->id ? 'selected' : '' }}>{{ $mod->modalidad }}</option>
                                @endforeach
                            </select>
                        </div>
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
                            <input
                                type="{{ str_contains($name, 'correo') ? 'email' : 'text' }}"
                                name="{{ $name }}"
                                value="{{ old($name) }}"
                                class="w-full border rounded px-3 py-2"
                                {{ !in_array($name, ['correo_alternativo', 'extension']) ? 'required' : '' }}>
                        </div>
                    @endforeach

                    {{-- Nivel Estudios del Coordinador --}}
                    <div>
                        <label class="block">Nivel Estudios</label>
                        <select name="nivel_estudio" class="w-full border rounded px-3 py-2" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach ($niveles_estudios as $nivel)
                                <option value="{{ $nivel->id }}" {{ old('nivel_estudio') == $nivel->id ? 'selected' : '' }}>{{ $nivel->nivel_estudios}}</option>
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
                            <input
                                type="{{ str_contains($name, 'correo') ? 'email' : 'text' }}"
                                name="{{ $name }}"
                                value="{{ old($name) }}"
                                class="w-full border rounded px-3 py-2"
                                {{ str_contains($name, 'extension') ? '' : 'required' }}>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Botón de guardar --}}
            <div class="text-end pt-6">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
