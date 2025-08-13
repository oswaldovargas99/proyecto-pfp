<div>
    <label class="block">Nombre *</label>
    <input type="text" name="name" value="{{ old('name', $usuario->name ?? '') }}" required class="w-full border rounded px-3 py-2">
    @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block">Correo electrónico *</label>
    <input type="email" name="email" value="{{ old('email', $usuario->email ?? '') }}" required class="w-full border rounded px-3 py-2">
    @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block">Contraseña {{ isset($usuario) ? '(dejar en blanco para no cambiar)' : '*' }}</label>
    <input type="password" name="password" class="w-full border rounded px-3 py-2" {{ isset($usuario) ? '' : 'required' }}>
    @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block">Rol *</label>
    <select name="rol_id" class="w-full border rounded px-3 py-2" required>
        <option value="">-- Seleccionar --</option>
        <option value="1" {{ old('rol_id', $usuario->rol_id ?? '') == 1 ? 'selected' : '' }}>Usuario</option>
        <option value="2" {{ old('rol_id', $usuario->rol_id ?? '') == 2 ? 'selected' : '' }}>Coordinador</option>
        <option value="3" {{ old('rol_id', $usuario->rol_id ?? '') == 3 ? 'selected' : '' }}>Administrador</option>
    </select>
    @error('rol_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block">Estatus *</label>
    <select name="activo" class="w-full border rounded px-3 py-2" required>
        <option value="1" {{ old('activo', $usuario->activo ?? 1) == 1 ? 'selected' : '' }}>Activo</option>
        <option value="0" {{ old('activo', $usuario->activo ?? 1) == 0 ? 'selected' : '' }}>Inactivo</option>
    </select>
</div>

<div class="flex justify-between mt-6">
    <a href="{{ route('admin.usuarios.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">← Regresar</a>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
        {{ isset($usuario) ? 'Actualizar' : 'Guardar' }}
    </button>
</div>
