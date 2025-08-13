<div class="border rounded shadow mb-4" x-data="{ openInforme: true }">
    <button type="button" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold" @click="openInforme = !openInforme">
        Informe
    </button>
    <div x-show="openInforme" class="p-4 space-y-4" x-transition>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Fecha</label>
                <input type="date" name="fecha" class="w-full border rounded px-3 py-2" value="{{ old('fecha', $informe->fecha ?? '') }}" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Categoría Mejora</label>
                <select name="categoria_mejora" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Selecciona --</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ old('categoria_mejora', $informe->categoria_mejora ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->categoria }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Criterio SNP</label>
                <select name="criterio_pnpc" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Selecciona --</option>
                    @foreach($criterios as $crit)
                        <option value="{{ $crit->id }}" {{ old('criterio_pnpc', $informe->criterio_pnpc ?? '') == $crit->id ? 'selected' : '' }}>
                            {{ $crit->criterio }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Tipo Beneficiario</label>
                <select name="tipo_beneficiario" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Selecciona --</option>
                    @foreach($beneficiarios as $ben)
                        <option value="{{ $ben->id }}" {{ old('tipo_beneficiario', $informe->tipo_beneficiario ?? '') == $ben->id ? 'selected' : '' }}>
                            {{ $ben->tipo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Número de Beneficiarios</label>
                <input type="number" name="numero_beneficiario" class="w-full border rounded px-3 py-2" value="{{ old('numero_beneficiario', $informe->numero_beneficiario ?? '') }}" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Monto Destinado</label>
                <input type="number" step="0.01" name="monto_destinado" class="w-full border rounded px-3 py-2" value="{{ old('monto_destinado', $informe->monto_destinado ?? '') }}" required>
            </div>
        </div>

        <div>
            <label class="block mb-1 font-medium">Impacto Académico</label>
            <textarea name="impacto_academico" rows="3" class="w-full border rounded px-3 py-2" required>{{ old('impacto_academico', $informe->impacto_academico ?? '') }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Concepto Gasto</label>
            <textarea name="concepto_gasto" rows="3" class="w-full border rounded px-3 py-2" required>{{ old('concepto_gasto', $informe->concepto_gasto ?? '') }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Actividad Realizada</label>
            <textarea name="actividad_realizada" rows="3" class="w-full border rounded px-3 py-2" required>{{ old('actividad_realizada', $informe->actividad_realizada ?? '') }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Comentarios</label>
            <textarea name="comentarios" rows="2" class="w-full border rounded px-3 py-2">{{ old('comentarios', $informe->comentarios ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="border rounded shadow" x-data="{ openDoc: true }">
    <button type="button" class="w-full text-left px-4 py-2 bg-gray-200 font-semibold" @click="openDoc = !openDoc">
        Documentos
    </button>
    <div x-show="openDoc" class="p-4 space-y-4" x-transition>
        <div>
            <label class="block mb-1 font-medium">Informe Firmado (PDF)</label>
            @if (!empty($informe->informe_firmado))
                <a href="{{ Storage::url($informe->informe_firmado) }}" class="text-blue-600 hover:underline" target="_blank">Ver archivo actual</a>
            @endif
            <input type="file" name="informe_firmado" accept="application/pdf" class="w-full mt-2">
        </div>
    </div>
</div>
