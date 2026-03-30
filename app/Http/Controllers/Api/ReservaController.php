<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vuelo;
use App\Models\Reserva;
use App\Models\Pasajero;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function store(Request $request)
{
    $request->validate([
        'vuelo_id' => 'required|exists:vuelos,id',
        'pasajero_id' => 'required|exists:pasajeros,id',
        'asiento' => 'required|string'
    ]);

    // 1. Buscamos el vuelo para ver si hay espacio
    $vuelo = Vuelo::find($request->vuelo_id);

    if ($vuelo->asientos_disponibles <= 0) {
        return response()->json([
            'error' => 'Vuelo Agotado',
            'mensaje' => 'Lo sentimos, ya no quedan asientos en este vuelo.'
        ], 422); // Error de validación de negocio
    }

    // 2. Creamos la reserva
    $reserva = Reserva::create([
        'vuelo_id' => $request->vuelo_id,
        'pasajero_id' => $request->pasajero_id,
        'asiento' => $request->asiento,
        'codigo_reserva' => 'RES-' . strtoupper(uniqid()) // Genera un código único
    ]);

    // 3. LA MAGIA: Restamos un asiento al vuelo
    $vuelo->decrement('asientos_disponibles');

    return response()->json([
        'mensaje' => '¡Reserva exitosa!',
        'datos' => $reserva,
        'asientos_restantes' => $vuelo->asientos_disponibles
    ], 201);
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
