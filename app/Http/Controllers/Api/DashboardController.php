<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vuelo;
use App\Models\Reserva;
use App\Models\Pasajero;
use App\Models\Nave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getStats(Request $request)
    {
        // Capturamos el rango de fechas (por defecto: hoy)
        $inicio = $request->query('desde', now()->startOfDay());
        $fin = $request->query('hasta', now()->endOfDay());

        // 1. Vuelos filtrados por fecha
        $queryVuelos = Vuelo::whereBetween('fecha_salida', [$inicio, $fin]);

        $vuelosPorEstado = (clone $queryVuelos)
            ->select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->get();

        // 2. Ocupación en ese rango de tiempo
        $totalAsientos = (clone $queryVuelos)->sum('asientos_disponibles');
        $capacidadTotal = (clone $queryVuelos)
            ->join('naves', 'vuelos.nave_id', '=', 'naves.id')
            ->sum('naves.capacidad');



        // 1. Resumen de Vuelos por Estado
        $vuelosPorEstado = Vuelo::select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->get();

        // 2. Ocupación Global (¿Qué tan llenos van nuestros aviones?)
        $totalAsientosDisponibles = Vuelo::sum('asientos_disponibles');
        // Para la capacidad total, necesitamos sumar la capacidad de las naves asignadas
        $capacidadTotalVuelos = Vuelo::join('naves', 'vuelos.nave_id', '=', 'naves.id')
            ->sum('naves.capacidad');

        $porcentajeOcupacion = ($capacidadTotalVuelos > 0) 
            ? round((($capacidadTotalVuelos - $totalAsientosDisponibles) / $capacidadTotalVuelos) * 100, 2)
            : 0;

        // 3. Top 3 Rutas más populares (Basado en reservas)
        $rutasPopulares = Reserva::join('vuelos', 'reservas.vuelo_id', '=', 'vuelos.id')
            ->select('vuelos.origen', 'vuelos.destino', DB::raw('count(*) as total_reservas'))
            ->groupBy('vuelos.origen', 'vuelos.destino')
            ->orderBy('total_reservas', 'desc')
            ->take(3)
            ->get();

        // 4. Contadores rápidos
        $totalPasajeros = Pasajero::count();
        $vuelosActivos = Vuelo::whereIn('estado', ['Programado', 'En Vuelo'])->count();

        return response()->json([
            'metricas_vuelos' => $vuelosPorEstado,
            'ocupacion_global_porcentaje' => $porcentajeOcupacion,
            'rutas_top' => $rutasPopulares,
            'totales_rapidos' => [
                'pasajeros_registrados' => $totalPasajeros,
                'vuelos_en_curso' => $vuelosActivos,
                'asientos_libres_total' => $totalAsientosDisponibles
            ]
        ], 200);
    }
}
