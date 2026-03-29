<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pasajero;
use App\Http\Resources\PasajeroResource;

class PasajeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pasajeros = Pasajero::all();
        return PasajeroResource::collection($pasajeros);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'vuelo_id'   => 'required|required|exists:vuelos,id',
            'nombre_completo' => 'required|string',
            'dni_pasaporte'       => 'required|unique:pasajeros,dni_pasaporte',
            'email'    => 'required|email'
        ]);

        $pasajero = Pasajero::create($datosValidados);

        return response()->json([
            'mensaje' => 'Pasajero registrado con éxito',
            'data' => new PasajeroResource($pasajero)
        ], 201); // 201 Created
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasajero $pasajero)
    {
        // 1. Validamos (esta vez los campos son 'sometimes' porque quizás solo cambia uno)
    $datos = $request->validate([
        'vuelo_id'   => 'sometimes|exists:vuelos,id',
        'nombre_completo' => 'sometimes|string',
        'email'    => 'sometimes|email'
    ]);

    // 2. Actualizamos el modelo con los datos que llegaron
    $pasajero->update($datos);

    // 3. Devolvemos el 200 OK con el recurso actualizado
    return response()->json([
        'mensaje' => '¡Pasajero actualizado correctamente!',
        'data' => new PasajeroResource($pasajero)
    ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pasajero $pasajero)
    {
        // Eliminamos el registro
    $pasajero->delete();

    // Devolvemos respuesta 200 OK según el estándar
    return response()->json([
        'mensaje' => 'Pasajero eliminado correctamente'
    ], 200);
    }
}
