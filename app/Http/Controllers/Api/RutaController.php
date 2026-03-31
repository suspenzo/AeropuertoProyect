<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ruta;
use App\Models\Vuelo;

class RutaController extends Controller
{
    // 1. Mostrar todas las rutas
    public function index()
    {
        $rutas = Ruta::all();
        return response()->json($rutas, 200);
    }

    // 2. Crear una nueva ruta
    public function store(Request $request)
    {
        $request->validate([
            'origen' => 'required|string|max:100',
            'destino' => 'required|string|max:100',
            'duracion_estimada_minutos' => 'required|integer|min:1',
            'distancia_km' => 'required|integer|min:1'
        ]);

        $ruta = Ruta::create($request->all());

        return response()->json([
            'mensaje' => 'Ruta creada exitosamente',
            'ruta' => $ruta
        ], 201);
    }

    // 3. Mostrar una ruta específica
    public function show($id)
    {
        $ruta = Ruta::find($id);

        if (!$ruta) {
            return response()->json(['error' => 'Ruta no encontrada'], 404);
        }

        return response()->json($ruta, 200);
    }

    // 4. Actualizar una ruta
    public function update(Request $request, $id)
    {
        $ruta = Ruta::find($id);

        if (!$ruta) {
            return response()->json(['error' => 'Ruta no encontrada'], 404);
        }

        $request->validate([
            'origen' => 'sometimes|string|max:100',
            'destino' => 'sometimes|string|max:100',
            'duracion_estimada_minutos' => 'sometimes|integer|min:1',
            'distancia_km' => 'sometimes|integer|min:1'
        ]);

        $ruta->update($request->all());

        return response()->json([
            'mensaje' => 'Ruta actualizada correctamente',
            'ruta' => $ruta
        ], 200);
    }

    // 5. Eliminar una ruta (Con protección)
    public function destroy($id)
    {
        $ruta = Ruta::find($id);

        if (!$ruta) {
            return response()->json(['error' => 'Ruta no encontrada'], 404);
        }

        // EL ESCUDO: Verificamos si hay vuelos programados con esta ruta
        $vuelosAsociados = Vuelo::where('ruta_id', $id)->count();
        
        if ($vuelosAsociados > 0) {
            return response()->json([
                'error' => 'Operación denegada',
                'mensaje' => "No puedes eliminar esta ruta porque hay {$vuelosAsociados} vuelo(s) utilizándola."
            ], 400);
        }

        $ruta->delete();

        return response()->json([
            'mensaje' => 'Ruta eliminada correctamente del sistema'
        ], 200);
    }
}
