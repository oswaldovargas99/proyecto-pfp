<div class="bg-white shadow rounded p-6 space-y-6">

    <!-- Sección 1: Datos Generales -->
    <div>
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Datos Generales</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="nombre_rector" class="block text-sm font-medium text-gray-700">Nombre del Rector *</label>
                <input type="text" name="nombre_rector" id="nombre_rector" value="{{ old('nombre_rector', $centro->nombre_rector ?? '') }}" required class="w-full border rounded px-3 py-2">
                @error('nombre_rector') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="tipo_centro_universitario" class="block text-sm font-medium text-gray-700">Tipo de Centro *</label>
                <select name="tipo_centro_universitario" id="tipo_centro_universitario" required class="w-full border rounded px-3 py-2">
                    <option value="">-- Selecciona --</option>
                    <option value="Centro Universitario Metropolitano" {{ old('tipo_centro_universitario', $centro->tipo_centro_universitario ?? '') == 'Centro Universitario Metropolitano' ? 'selected' : '' }}>
                        Centro Universitario Metropolitano
                    </option>
                    <option value="Centro Universitario Regional" {{ old('tipo_centro_universitario', $centro->tipo_centro_universitario ?? '') == 'Centro Universitario Regional' ? 'selected' : '' }}>
                        Centro Universitario Regional
                    </option>
                </select>
                @error('tipo_centro_universitario') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="centro_universitario" class="block text-sm font-medium text-gray-700">Nombre del Centro *</label>
                <input type="text" name="centro_universitario" id="centro_universitario" value="{{ old('centro_universitario', $centro->centro_universitario ?? '') }}" required class="w-full border rounded px-3 py-2">
                @error('centro_universitario') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="siglas" class="block text-sm font-medium text-gray-700">Siglas *</label>
                <input type="text" name="siglas" id="siglas" value="{{ old('siglas', $centro->siglas ?? '') }}" required class="w-full border rounded px-3 py-2">
                @error('siglas') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="telefonos" class="block text-sm font-medium text-gray-700">Teléfonos *</label>
                <input type="text" name="telefonos" id="telefonos" value="{{ old('telefonos', $centro->telefonos ?? '') }}" required class="w-full border rounded px-3 py-2">
                @error('telefonos') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="sitio_web" class="block text-sm font-medium text-gray-700">Sitio Web</label>
                <input type="url" name="sitio_web" id="sitio_web" value="{{ old('sitio_web', $centro->sitio_web ?? '') }}" class="w-full border rounded px-3 py-2">
                @error('sitio_web') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="vigente" class="block text-sm font-medium text-gray-700">¿Vigente? *</label>
                <select name="vigente" id="vigente" class="w-full border rounded px-3 py-2" required>
                    <option value="1" {{ old('vigente', $centro->vigente ?? '') == 1 ? 'selected' : '' }}>Sí</option>
                    <option value="0" {{ old('vigente', $centro->vigente ?? '') == 0 ? 'selected' : '' }}>No</option>
                </select>
                @error('vigente') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <!-- Sección 2: Ubicación -->
    <div>
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Ubicación</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="direccion" class="block text-sm font-medium text-gray-700">Dirección *</label>
                <input type="text" name="direccion" id="direccion" value="{{ old('direccion', $centro->direccion ?? '') }}" required class="w-full border rounded px-3 py-2">
                @error('direccion') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="colonia" class="block text-sm font-medium text-gray-700">Colonia *</label>
                <input type="text" name="colonia" id="colonia" value="{{ old('colonia', $centro->colonia ?? '') }}" required class="w-full border rounded px-3 py-2">
                @error('colonia') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="codigo_postal" class="block text-sm font-medium text-gray-700">Código Postal *</label>
                <input type="text" name="codigo_postal" id="codigo_postal" value="{{ old('codigo_postal', $centro->codigo_postal ?? '') }}" required class="w-full border rounded px-3 py-2">
                @error('codigo_postal') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="municipio" class="block text-sm font-medium text-gray-700">Municipio *</label>
                <input type="text" name="municipio" id="municipio" value="{{ old('municipio', $centro->municipio ?? '') }}" required class="w-full border rounded px-3 py-2">
                @error('municipio') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700">Estado *</label>
                <!-- Campo fijo: Estado (readonly para mostrar pero no permitir editar) -->
                <input type="text" name="estado" id="estado" value="Jalisco" readonly class="w-full border rounded px-3 py-2 bg-gray-100 cursor-not-allowed">
                @error('estado') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="pais" class="block text-sm font-medium text-gray-700">País *</label>
                <!-- Campo fijo: País (readonly para mostrar pero no permitir editar) -->
                <input type="text" name="pais" id="pais" value="México" readonly class="w-full border rounded px-3 py-2 bg-gray-100 cursor-not-allowed">
                @error('pais') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <!-- Botón -->
    <div class="mt-6 flex justify-between items-center">
        <a href="{{ route('admin.centros.index') }}"
        class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
            ← Regresar
        </a>

        <button type="submit"
            class="{{ isset($centros) ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-600 hover:bg-green-700' }} text-white px-6 py-2 rounded">
            {{ isset($centros) ? 'Actualizar' : 'Guardar' }}
        </button>
    </div>
    
</div>