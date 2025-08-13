<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Registros de Datos Generales
        </h2>
    </x-slot>

    <div class="py-6 px-4">
        <div class="max-w-7xl mx-auto bg-white p-6 shadow rounded">
            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                <thead class="bg-gray-100 font-semibold">
                    <tr>
                        <th class="px-4 py-2">Centro Universitario</th>
                        <th class="px-4 py-2">Código</th>
                        <th class="px-4 py-2">Clave SNP</th>
                        <th class="px-4 py-2">Nombre del Coordinador</th>
                        <th class="px-4 py-2">Programa de Posgrado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($datos as $dato)
                        <tr>
                            <td class="px-4 py-2">{{ $dato->centro_universitario }}</td>
                            <td class="px-4 py-2">{{ $dato->codigo }}</td>
                            <td class="px-4 py-2">{{ $dato->clave_snp }}</td>
                            <td class="px-4 py-2">{{ $dato->nombre_coordinador }}</td>
                            <td class="px-4 py-2">{{ $dato->nombre_posgrado }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
