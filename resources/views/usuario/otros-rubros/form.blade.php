@csrf

{{-- Rubro --}}
<div>
    <label for="rubro" class="block font-medium text-sm text-gray-700">Rubro</label>
    <input type="text" name="rubro" id="rubro" value="{{ old('rubro', $otros_rubro->rubro ?? '') }}" required
           class="w-full mt-1 border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
</div>

{{-- Descripción --}}
<div>
    <label for="descripcion" class="block font-medium text-sm text-gray-700">Descripción</label>
    <textarea name="descripcion" id="descripcion" rows="3"
              class="w-full mt-1 border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('descripcion', $otros_rubro->descripcion ?? '') }}</textarea>
</div>

{{-- Monto --}}
<div>
    <label for="monto" class="block font-medium text-sm text-gray-700">Monto</label>
    <input type="number" name="monto" id="monto" min="1" step="0.01" value="{{ old('monto', $otros_rubro->monto ?? '') }}" required
           class="w-full mt-1 border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
</div>

{{-- Fecha --}}
<div>
    <label for="fecha" class="block font-medium text-sm text-gray-700">Fecha</label>
    <input type="date" name="fecha" id="fecha" value="{{ old('fecha', $otros_rubro->fecha ?? '') }}" required
           class="w-full mt-1 border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500">
</div>