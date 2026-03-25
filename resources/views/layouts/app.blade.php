<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Vuelos - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-blue-900 text-white shadow-lg p-4 mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('layouts.dashboard') }}" class="text-xl font-bold tracking-wider">
                ✈️ AEROPUERTO INTERNACIONAL
            </a>
            <div class="space-x-4">
                <a href="{{ route('vuelos.dashboard') }}" class="hover:text-blue-200 transition">Dashboard</a>
                <a href="{{ route('vuelos.index') }}" class="hover:text-blue-200 transition">Vuelos</a>
                <a href="{{ route('aerolineas.index') }}" class="hover:text-blue-200 transition">Aerolineas </a>
                <a href="{{ route('pasajeros.index') }}" class="hover:text-blue-200 transition">Pasajeros </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 pb-12">
        @yield('content')
    </main>

    <footer class="bg-white border-t p-6 mt-auto text-center text-gray-500 text-sm">
        &copy; 2026 - Sistema de Gestión de Vuelos | Proyecto UPDS
    </footer>

</body>
</html>