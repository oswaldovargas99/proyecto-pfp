<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Solicitudes Capturadas - Filtro Dinámico
        </h2>
    </x-slot>

    <div class="py-4 px-6 space-y-4">
        <div class="flex space-x-4">
            <select id="filtro-centro" class="border rounded px-3 py-1">
                <option value="">-- Todos los Centros --</option>
                <option value="3">CUCEA</option>
                <option value="4">CUCSH</option>
                <!-- Agrega más opciones reales -->
            </select>

            <input type="number" id="filtro-anio" class="border rounded px-3 py-1" value="{{ now()->year }}" />
        </div>

        <table id="tabla-solicitudes" class="display nowrap w-full border border-gray-300 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th>ID</th>
                    <th>Coordinador</th>
                    <th>Código</th>
                    <th>Clave SNP</th>
                    <th>Modalidad</th>
                    <th>Fecha</th>
                    <th>Monto Rubro</th>
                    <th>Otro Rubro</th>
                    <th>Informe</th>
                    <th>Acta Subida</th>
                </tr>
            </thead>
        </table>
    </div>

    <script>
    function cargarTabla() {
        let anio = document.getElementById('filtro-anio').value;
        let centro = document.getElementById('filtro-centro').value;

        $('#tabla-solicitudes').DataTable({
            destroy: true,
            responsive: true,
            ajax: {
                url: '{{ route("coordinador.solicitudes.datatables") }}',
                data: {
                    anio: anio,
                    centro_universitario: centro
                }
            },
            columns: [
                { data: 'id' },
                { data: 'nombre_coordinador' },
                { data: 'codigo' },
                { data: 'clave_snp' },
                { data: 'modalidad' },
                { data: 'fecha_solicitud' },
                { data: 'monto_rubro' },
                { data: 'otro_rubro' },
                { data: 'resultados_logrados' },
                { data: 'acta_subida' }
            ],
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
            }
        });
    }

    document.getElementById('filtro-centro').addEventListener('change', cargarTabla);
    document.getElementById('filtro-anio').addEventListener('change', cargarTabla);

    document.addEventListener("DOMContentLoaded", cargarTabla);
    </script>
</x-app-layout>
