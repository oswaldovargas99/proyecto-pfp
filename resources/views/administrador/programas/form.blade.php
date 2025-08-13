
@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="clave_posgrado" class="block text-sm font-medium text-gray-700">Clave *</label>
        <input type="text" name="clave_posgrado" id="clave_posgrado"
               value="{{ old('clave_posgrado', $programa->clave_posgrado ?? '') }}"
               required class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label for="nombre_posgrado" class="block text-sm font-medium text-gray-700">Nombre del Posgrado *</label>
        <input type="text" name="nombre_posgrado" id="nombre_posgrado"
               value="{{ old('nombre_posgrado', $programa->nombre_posgrado ?? '') }}"
               required class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label for="coordinador_posgrado" class="block text-sm font-medium text-gray-700">Coordinador *</label>
        <input type="text" name="coordinador_posgrado" id="coordinador_posgrado"
               value="{{ old('coordinador_posgrado', $programa->coordinador_posgrado ?? '') }}"
               required class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label for="genero" class="block text-sm font-medium text-gray-700">Género *</label>
        <select name="genero" id="genero" required class="w-full border rounded px-3 py-2">
            <option value="" disabled {{ old('genero', $programa->genero ?? '') == '' ? 'selected' : '' }}>-- Seleccionar --</option>
            <option value="M" {{ old('genero', $programa->genero ?? '') == 'M' ? 'selected' : '' }}>Masculino</option>
            <option value="F" {{ old('genero', $programa->genero ?? '') == 'F' ? 'selected' : '' }}>Femenino</option>
        </select>
    </div>

    <div>
        <label for="nivel_academico" class="block text-sm font-medium text-gray-700">Nivel Académico *</label>
        <select name="nivel_academico" id="nivel_academico" required class="w-full border rounded px-3 py-2">
            <option value="" disabled selected>-- Seleccionar --</option>
            @foreach ($niveles as $nivel)
            <option value="{{ $nivel->id }}" {{ old("nivel_academico", $programa->nivel_academico ?? '') == $nivel->id ? 'selected' : '' }}>{{ $nivel->nivel_academico }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="centro_universitario" class="block text-sm font-medium text-gray-700">Centro Universitario *</label>
        <select name="centro_universitario" id="centro_universitario" required class="w-full border rounded px-3 py-2">
            <option value="" disabled selected>-- Seleccionar --</option>
            @foreach ($centros as $centro)
            <option value="{{ $centro->id }}" {{ old("centro_universitario", $programa->centro_universitario ?? "") == $centro->id ? "selected" : "" }}>{{ $centro->centro_universitario }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="estatus" class="block text-sm font-medium text-gray-700">Estatus *</label>
        <select name="estatus" id="estatus" required class="w-full border rounded px-3 py-2">
            <option value="" disabled {{ old('estatus', $programa->estatus ?? '') == '' ? 'selected' : '' }}>-- Seleccionar --</option>
            <option value="Activo" {{ old('estatus', $programa->estatus ?? '') == 'Activo' ? 'selected' : '' }}>Activo</option>
            <option value="Inactivo" {{ old('estatus', $programa->estatus ?? '') == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>

    <div>
        <label for="anio" class="block text-sm font-medium text-gray-700">Año *</label>
        <input type="number" name="anio" id="anio"
               value="{{ old('anio', $programa->anio ?? '') }}"
               min="2000" max="{{ date('Y') }}"
               required class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label for="convocatoria" class="block text-sm font-medium text-gray-700">Convocatoria *</label>
        <input type="text" name="convocatoria" id="convocatoria"
               value="{{ old('convocatoria', $programa->convocatoria ?? '') }}"
               required class="w-full border rounded px-3 py-2">
    </div>
</div>

<div class="mt-6 flex justify-between items-center">
    <a href="{{ route('admin.programas.index') }}"
       class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
        ← Regresar
    </a>

    <button type="submit"
        class="{{ isset($programa) ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-600 hover:bg-green-700' }} text-white px-6 py-2 rounded">
        {{ isset($programa) ? 'Actualizar' : 'Guardar' }}
    </button>
</div>

