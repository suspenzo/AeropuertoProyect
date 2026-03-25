@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6">
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-extrabold text-gray-800">Bienvenido al Sistema Aeroportuario ✈️</h1>
        <p class="text-gray-600 mt-2">Resumen general de las operaciones actuales</p>
    </div>

    <!-- Contenedor de Tarjetas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Tarjeta Aerolíneas -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-blue-500 hover:scale-105 transition-transform">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full text-blue-600 text-3xl">🏢</div>
                <div class="ml-4">
                    <h2 class="text-gray-500 font-bold uppercase text-xs tracking-wider">Aerolíneas</h2>
                    <p class="text-3xl font-black text-gray-800">{{ $totalAerolineas }}</p>
                </div>
            </div>
            <a href="{{ route('aerolineas.index') }}" class="block mt-4 text-sm text-blue-600 font-semibold hover:underline">Ver todas &rarr;</a>
        </div>

        <!-- Tarjeta Vuelos -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-green-500 hover:scale-105 transition-transform">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full text-green-600 text-3xl">🛫</div>
                <div class="ml-4">
                    <h2 class="text-gray-500 font-bold uppercase text-xs tracking-wider">Vuelos Activos</h2>
                    <p class="text-3xl font-black text-gray-800">{{ $totalVuelos }}</p>
                </div>
            </div>
            <a href="{{ route('vuelos.index') }}" class="block mt-4 text-sm text-green-600 font-semibold hover:underline">Gestionar vuelos &rarr;</a>
        </div>

        <!-- Tarjeta Pasajeros -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-purple-500 hover:scale-105 transition-transform">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full text-purple-600 text-3xl">👥</div>
                <div class="ml-4">
                    <h2 class="text-gray-500 font-bold uppercase text-xs tracking-wider">Pasajeros</h2>
                    <p class="text-3xl font-black text-gray-800">{{ $totalPasajeros }}</p>
                </div>
            </div>
            <a href="{{ route('pasajeros.index') }}" class="block mt-4 text-sm text-purple-600 font-semibold hover:underline">Lista de viajeros &rarr;</a>
        </div>

    </div>

    <!-- Un pequeño mensaje de estado -->
    <div class="mt-12 bg-blue-50 border-l-4 border-blue-400 p-4 rounded shadow-sm">
        <p class="text-blue-700 font-medium">
            <strong>Estado del Sistema:</strong> Operativo. Los datos mostrados son en tiempo real desde la base de datos MariaDB.
        </p>
    </div>
</div>
@endsection