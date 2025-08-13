<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles and Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- 
    <!-- Opcional Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    --}}
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
            <main class="pb-8">
                {{ $slot }}
            </main>
    </div>

    <footer class="bg-gray-100 py-6 mt-10">
        <div class="footer-dynamic text-center max-w-6xl mx-auto px-4">
            <img src="{{ asset('storage/images/logo_cgipv02.png') }}" alt="Logo CGIPV" class="footer-logo mx-auto mb-3" style="max-height: 100px;">
            <strong class="block mb-1 text-gray-700">Coordinación General de Investigación, Posgrado y Vinculación</strong>
            <p class="text-gray-600">Av. Juárez No. 976, Colonia Centro, C.P. 44100, Guadalajara, Jalisco, México</p>
            <p class="text-gray-600">Teléfonos: +52 (33) 3134-2297 Ext. 12297 | Coordinación de Posgrado: +52 (33) 3540-3007</p>

            <div class="social-icons flex justify-center gap-4 mt-3" aria-label="Redes sociales CGIPV">
                <a href="https://www.facebook.com/CienciaUDG?locale=es_LA" target="_blank" aria-label="Facebook CGIPV" class="text-gray-600 hover:text-blue-600 transition">
                    <!-- Facebook SVG -->
                </a>
                <a href="https://twitter.com/CGIPV" target="_blank" aria-label="Twitter CGIPV" class="text-gray-600 hover:text-blue-400 transition">
                    <!-- Twitter SVG -->
                </a>
                <a href="https://www.linkedin.com/company/cgipv" target="_blank" aria-label="LinkedIn CGIPV" class="text-gray-600 hover:text-blue-700 transition">
                    <!-- LinkedIn SVG -->
                </a>
            </div>

            <div class="footer-links mt-3 space-x-2 text-sm">
                <a class="text-blue-600 hover:underline" href="http://vicerrectoriaacademica.udg.mx/" target="_blank">CGIPV</a> |
                <a class="text-blue-600 hover:underline" href="https://transparencia.udg.mx/aviso-confidencialidad-integral" target="_blank">Política de privacidad y manejo de datos</a>
            </div>

            <p class="mt-3 text-xs text-gray-500">Derechos reservados ©1997 - 2024. Universidad de Guadalajara.</p>
        </div>
    </footer>

    <!-- Opcional Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
