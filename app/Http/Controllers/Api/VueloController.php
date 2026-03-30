<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vuelo;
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
            'aerolinea_id'      => 'required|exists:aerolineas,id',
            'nave_id'              => 'required|exists:naves,id',
            'codigo_vuelo'      => 'required|unique:vuelos,codigo_vuelo',
            'origen'            => 'required|string',
            'destino'           => 'required|string',
            'asientos_disponibles' => 'required|integer',
            'precio'            => 'required|numeric',
        ]);

        $nuevoVuelo = Vuelo::create($datosValidados);

        // Devolvemos el vuelo creado envuelto en el Resource
        // Usamos el código 201 (Created)
        return response()->json([
            'mensaje' => '¡Vuelo registrado correctamente desde la API!',
            'data' => new VueloResource($nuevoVuelo)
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
        $vuelo->delete();
        
        return response()->json([
            'mensaje' => 'Vuelo enviado a la papelera (Soft Delete)'
        ], 200);
    }
}
