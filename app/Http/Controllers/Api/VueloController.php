<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vuelo;
use App\Models\Nave;
use App\Models\Ruta;
use Carbon\Carbon;
use App\Http\Resources\VueloResource;
use Illuminate\Http\Request;

class VueloController extends Controller
{
    // 1. LISTAR VUELOS (GET /api/vuelos)
    public function index()
    {
        // Traemos los vuelos con su aerolínea (Eager Loading)
        $vuelos = Vuelo::with('aerolinea')->get();

        // Usamos ::collection porque son muchos vuelos
        // Laravel devolverá automáticamente un 200 OK
        return VueloResource::collection($vuelos);
    }

    // 2. GUARDAR VUELO (POST /api/vuelos)
    public function store(Request $request)
    {
        // Validación al estilo del docente
        $datosValidados = $request->validate([
            'ruta_id'      => 'required|exists:rutas,id',
            'aerolinea_id'      => 'required|exists:aerolineas,id',
            'nave_id'              => 'required|exists:naves,id',
            'codigo_vuelo'      => 'required|unique:vuelos,codigo_vuelo',
            'fecha_salida' => 'required|date',
            'asientos_disponibles' => 'required|integer',
            'precio'            => 'required|numeric',
        ]);

        // 2. ¡EL ESCUDO DE SEGURIDAD!
        $nave = Nave::find($request->nave_id);

        if ($request->asientos_disponibles > $nave->capacidad) {
            // Retornamos un error 422 (Unprocessable Entity)
            return response()->json([
                'error' => 'Operación denegada',
                'mensaje' => "El avión seleccionado ({$nave->modelo}) solo tiene capacidad para {$nave->capacidad} pasajeros."
            ], 422);
        }

        // 3. Cálculos de Ruta
        // Buscamos la ruta con Eloquent (Sin SQL manual)
        $ruta = Ruta::find($request->ruta_id);
        // Calculamos la llegada con la librería Carbon
        $fecha_llegada = Carbon::parse($request->fecha_salida)
                        ->addMinutes($ruta->duracion_estimada_minutos);

        $vuelo = Vuelo::create([
            'aerolinea_id' => $request->aerolinea_id,
            'nave_id'      => $request->nave_id,
            'ruta_id'      => $request->ruta_id,
            'codigo_vuelo' => $request->codigo_vuelo,
            'origen'       => $ruta->origen,
            'destino'      => $ruta->destino,
            'fecha_salida' => $request->fecha_salida,
            'fecha_llegada' => $fecha_llegada,
            'precio'       => $request->precio,
            'asientos_disponibles' => $request->asientos_disponibles
        ]);

/*
        $nuevoVuelo = Vuelo::create($datosValidados);
        // Devolvemos el vuelo creado envuelto en el Resource
        // Usamos el código 201 (Created)
        return response()->json([
            'mensaje' => '¡Vuelo registrado correctamente desde la API!',
            'data' => new VueloResource($nuevoVuelo)
        ], 201);
*/

        return response()->json([
        'mensaje' => 'Vuelo calculado y programado',
        'detalles_ruta' => [
            'distancia' => $ruta->distancia_km . ' km',
            'duracion' => $ruta->duracion_estimada_minutos . ' min',
            'llegada_estimada' => $fecha_llegada->toDateTimeString()
        ],
        'vuelo' => $vuelo
    ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    
    // MÉTODO PARA ACTUALIZAR (PUT)
public function update(Request $request, Vuelo $vuelo) 
{
    $datos = $request->validate([
        'aerolinea_id'         => 'sometimes|exists:aerolineas,id',
        'codigo_vuelo'         => 'sometimes|unique:vuelos,codigo_vuelo,' . $vuelo->id,
        'origen'               => 'sometimes|string',
        'destino'              => 'sometimes|string',
        'asientos_disponibles' => 'sometimes|integer',
        'precio'               => 'sometimes|numeric',
    ]);

    $vuelo->update($datos);

    return response()->json([
        'mensaje' => '¡Vuelo actualizado con éxito!',
        'data' => new VueloResource($vuelo)
    ], 200);
}

    // 3. ELIMINAR VUELO (DELETE /api/vuelos/{id})
    public function destroy(string $id)
    {
        $vuelo = Vuelo::findOrFail($id);
        $vuelo->delete();
        
        return response()->json([
            'mensaje' => 'Vuelo enviado a la papelera (Soft Delete)',
            // Devolvemos el vuelo para que veas que ahora tiene un 'deleted_at'
            'vuelo_eliminado' => $vuelo
        ], 200);
    }
}
