<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vuelo;
use App\Models\Reserva;
use App\Models\Pasajero;
use App\Models\Nave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function getStats(Request $request)
    {
        try {
            // 1. Capturamos el rango de fechas (desde Vue)
            $inicio = Carbon::parse($request->query('desde', now()))->startOfDay();
            $fin = Carbon::parse($request->query('hasta', now()))->endOfDay();

            // 2. Definimos la consulta base filtrada por fecha
            // Usamos clone para reutilizar esta misma base en diferentes cálculos
            $queryVuelos = Vuelo::whereBetween('fecha_salida', [$inicio, $fin]);

            // --- CÁLCULO DE MÉTRICAS FILTRADAS ---

            // A. Resumen de Vuelos por Estado en este rango
            $vuelosPorEstado = (clone $queryVuelos)
                ->select('estado', DB::raw('count(*) as total'))
                ->groupBy('estado')
                ->get();

            // B. Ocupación Global en este rango
            $totalAsientosDisponibles = (int) $queryVuelos->sum('asientos_disponibles');
            
            $capacidadTotalVuelos = (clone $queryVuelos)
                ->join('naves', 'vuelos.nave_id', '=', 'naves.id')
                ->sum('naves.capacidad');

            $porcentajeOcupacion = ($capacidadTotalVuelos > 0) 
                ? round((($capacidadTotalVuelos - $totalAsientosDisponibles) / $capacidadTotalVuelos) * 100, 2)
                : 0;

            // C. Top 3 Rutas más populares en este rango (basado en reservas de esos vuelos)
            $rutasPopulares = (clone $queryVuelos)
                ->join('reservas', 'vuelos.id', '=', 'reservas.vuelo_id')
                ->join('rutas', 'vuelos.ruta_id', '=', 'rutas.id')
                ->select('vuelos.id as vuelo_id','vuelos.origen', 'vuelos.destino','rutas.distancia_km', DB::raw('count(reservas.id) as total_reservas'))
                ->groupBy('vuelos.id','vuelos.origen', 'vuelos.destino', 'rutas.distancia_km')
                ->orderBy('total_reservas', 'desc')
                ->limit(3)
                ->get();

            // D. Contadores rápidos
            $vuelosEnRango = (clone $queryVuelos)->count();
            // Los pasajeros totales suelen ser globales, pero si quieres solo los del rango:
            $totalPasajeros = Pasajero::count(); 

            // NUEVO: Calculamos las rutas activas (únicas) en este rango de fechas
            $rutasActivas = (clone $queryVuelos)
            ->select('origen', 'destino')
            ->distinct()
            ->get()
            ->count();

            
            // 3. Retorno del JSON con la estructura que espera tu Vue
            return response()->json([
                'metricas_vuelos' => $vuelosPorEstado,
                'ocupacion_global_porcentaje' => $porcentajeOcupacion,
                'rutas_top' => $rutasPopulares,
                'totales_rapidos' => [
                    'pasajeros_registrados' => $totalPasajeros,
                    'vuelos_en_curso' => $vuelosEnRango, // Ahora sí cambia según la fecha
                    'rutas_activas' => $rutasActivas,
                    'asientos_libres_total' => (int)$totalAsientosDisponibles
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al procesar estadísticas',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}