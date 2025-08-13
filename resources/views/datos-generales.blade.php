<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Formulario de Datos Generales</h2>
    </x-slot>

    <div class="py-6 px-4">
        <form action="{{ route('datos-generales.store') }}" method="POST" class="max-w-5xl mx-auto bg-white p-6 rounded shadow space-y-6">
            @csrf

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <strong class="font-bold">✔ Éxito:</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <strong class="font-bold">Error:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- DATOS DEL POSGRADO --}}
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Datos del Posgrado</h3>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block">Centro Universitario</label>
                    <select name="centro_universitario" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach(['CUCEI','CUCEA','CUCS','CUCSH','CUALTOS'] as $cu)
                            <option value="{{ $cu }}" {{ old('centro_universitario') == $cu ? 'selected' : '' }}>{{ $cu }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block">Nombre del Posgrado</label>
                    <input type="text" name="nombre_posgrado" value="{{ old('nombre_posgrado') }}" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block">Nivel Académico</label>
                    <select name="nivel_academico" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach(['Maestría', 'Especialidad', 'Doctorado'] as $nivel)
                            <option value="{{ $nivel }}" {{ old('nivel_academico') == $nivel ? 'selected' : '' }}>{{ $nivel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block">Orientación</label>
                    <select name="orientacion" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach(['Investigación', 'Especializante'] as $o)
                            <option value="{{ $o }}" {{ old('orientacion') == $o ? 'selected' : '' }}>{{ $o }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block">Modalidad</label>
                    <select name="modalidad" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach(['Escolarizada', 'A Distancia', 'SemiEscolarizada'] as $mod)
                            <option value="{{ $mod }}" {{ old('modalidad') == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- DATOS DEL COORDINADOR --}}
            <h3 class="text-lg font-semibold text-gray-700 pt-6 mb-2">Datos del Coordinador</h3>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="block">Código</label><input type="text" name="codigo" value="{{ old('codigo') }}" class="w-full border rounded px-3 py-2" required></div>
                <div><label class="block">Clave SNP</label><input type="text" name="clave_snp" value="{{ old('clave_snp') }}" class="w-full border rounded px-3 py-2" required></div>
                <div><label class="block">Nombre del Coordinador</label><input type="text" name="nombre_coordinador" value="{{ old('nombre_coordinador') }}" class="w-full border rounded px-3 py-2" required></div>
                <div><label class="block">Correo Institucional</label><input type="email" name="correo_institucional" value="{{ old('correo_institucional') }}" class="w-full border rounded px-3 py-2" required></div>
                <div><label class="block">Correo Alternativo</label><input type="email" name="correo_alternativo" value="{{ old('correo_alternativo') }}" class="w-full border rounded px-3 py-2"></div>
                <div><label class="block">Teléfono</label><input type="text" name="telefono" value="{{ old('telefono') }}" class="w-full border rounded px-3 py-2" required></div>
                <div><label class="block">Extensión</label><input type="text" name="extension" value="{{ old('extension') }}" class="w-full border rounded px-3 py-2"></div>
                <div><label class="block">Celular</label><input type="text" name="celular" value="{{ old('celular') }}" class="w-full border rounded px-3 py-2" required></div>
            </div>

            {{-- DATOS DEL ASISTENTE --}}
            <h3 class="text-lg font-semibold text-gray-700 pt-6 mb-2">Datos del Asistente</h3>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="block">Nombre del Asistente</label><input type="text" name="nombre_asistente" value="{{ old('nombre_asistente') }}" class="w-full border rounded px-3 py-2" required></div>
                <div><label class="block">Correo del Asistente</label><input type="email" name="correo_asistente" value="{{ old('correo_asistente') }}" class="w-full border rounded px-3 py-2" required></div>
                <div><label class="block">Teléfono</label><input type="text" name="telefono_asistente" value="{{ old('telefono_asistente') }}" class="w-full border rounded px-3 py-2" required></div>
                <div><label class="block">Extensión</label><input type="text" name="extension_asistente" value="{{ old('extension_asistente') }}" class="w-full border rounded px-3 py-2"></div>
                <div><label class="block">Celular</label><input type="text" name="celular_asistente" value="{{ old('celular_asistente') }}" class="w-full border rounded px-3 py-2" required></div>
            </div>

            {{-- BOTÓN DE GUARDAR --}}
            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
                    ✔ Guardar Datos Generales
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
