@extends('layouts.app')

@section('title', 'Dashboard de Vuelos')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">📊 Panel de Estadísticas</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-600">
            <p class="text-gray-500 text-sm font-medium uppercase">Total de Vuelos</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalVuelos }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
            <p class="text-gray-500 text-sm font-medium uppercase">Precio Promedio</p>
            <p class="text-3xl font-bold text-gray-800">{{ number_format($precioPromedio, 2) }} Bs.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-500">
            <p class="text-gray-500 text-sm font-medium uppercase">Asientos Disponibles</p>
            <p class="text-3xl font-bold text-gray-800">{{ $asientosTotales }}</p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-xl shadow-md">
        <h2 class="text-xl font-bold mb-4 text-gray-700">Distribución de Vuelos por Origen</h2>
        <div class="max-w-md mx-auto">
            <canvas id="graficoVuelos"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('graficoVuelos').getContext('2d');
    new Chart(ctx, {
        type: 'bar', // Puedes cambiarlo a 'pie' o 'doughnut'
        data: {
            labels: {!! json_encode($datosGrafico->pluck('destino')) !!},
            datasets: [{
                label: 'Precio Promedio (Bs.)',
                data: {!! json_encode($datosGrafico->pluck('promedio')) !!},
                backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'],
                borderColor: '#1e3a8a',     // Borde azul oscuro
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Precio en Bolivianos (Bs.)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Ciudades de Destino'
                    }
                }
            }
        }
    });
</script>
@endsection