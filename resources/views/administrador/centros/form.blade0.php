<div class="bg-white shadow rounded p-6 space-y-4">
    <div>
        <label class="block text-sm font-medium">Responsable</label>
        <input type="text" name="nombre_rector" value="{{ old('nombre_rector', $centro->nombre_rector ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium">Tipo de Centro</label>
        <select name="tipo_centro_universitario" class="w-full border rounded px-3 py-2">
            <option value="Centro Universitario" {{ old('tipo_centro_universitario', $centro->tipo_centro_universitario ?? '') == 'Centro Universitario Metropolitano' ? 'selected' : '' }}>Centro Universitario Metropolitano</option>
            <option value="Sistema Temático" {{ old('tipo_centro_universitario', $centro->tipo_centro_universitario ?? '') == 'Centro Universitario Regional' ? 'selected' : '' }}>Centro Universitario Regional</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium">Centro Universitario</label>
        <input type="text" name="centro_universitario" value="{{ old('centro_universitario', $centro->centro_universitario ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium">Siglas</label>
        <input type="text" name="siglas" value="{{ old('siglas', $centro->siglas ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium">Dirección</label>
        <input type="text" name="direccion" value="{{ old('direccion', $centro->direccion ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium">Teléfonos</label>
        <input type="text" name="telefonos" value="{{ old('telefonos', $centro->telefonos ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium">Municipio</label>
        <input type="text" name="municipio" value="{{ old('municipio', $centro->municipio ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium">Estado</label>
        <input type="text" name="estado" value="{{ old('estado', $centro->estado ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium">País</label>
        <input type="text" name="pais" value="{{ old('pais', $centro->pais ?? '') }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium">Vigente</label>
        <select name="vigente" class="w-full border rounded px-3 py-2">
            <option value="1" {{ old('vigente', $centro->vigente ?? '') == 1 ? 'selected' : '' }}>Sí</option>
            <option value="0" {{ old('vigente', $centro->vigente ?? '') == 0 ? 'selected' : '' }}>No</option>
        </select>
    </div>

    <div class="pt-4 text-right">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Guardar</button>
    </div>
</div>
