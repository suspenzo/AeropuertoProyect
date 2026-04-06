<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vuelo;
use App\Models\Reserva;
use App\Models\Pasajero;
use App\Http\Resources\ReservaResource;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservas = Reserva::all();
        return ReservaResource::collection($reservas);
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

    // ¿HAY ASIENTOS?
    if ($vuelo->asientos_disponibles <= 0) {
        return response()->json([
            'error' => 'Vuelo agotado',
            'mensaje' => 'Lo sentimos, ya no quedan asientos disponibles en este vuelo.'
        ], 400);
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

    public function update(Request $request, $id)
{
    // 1. Validamos que el nuevo vuelo exista
    $request->validate([
        'vuelo_id' => 'required|exists:vuelos,id'
    ]);

    $reserva = Reserva::find($id);
    
    if (!$reserva) {
        return response()->json(['error' => 'Reserva no encontrada'], 404);
    }

    // Si el pasajero eligió el mismo vuelo que ya tenía, no hacemos nada
    if ($reserva->vuelo_id == $request->vuelo_id) {
        return response()->json(['mensaje' => 'La reserva ya está en este vuelo'], 200);
    }

    $vueloNuevo = Vuelo::find($request->vuelo_id);

    // 2. ¿El nuevo vuelo tiene espacio?
    if ($vueloNuevo->asientos_disponibles <= 0) {
        return response()->json(['error' => 'El nuevo vuelo está lleno'], 400);
    }

    // 3. Devolvemos el asiento al vuelo viejo
    $vueloViejo = $reserva->vuelo;
    if ($vueloViejo) {
        $vueloViejo->increment('asientos_disponibles');
    }

    // 4. Quitamos el asiento del vuelo nuevo
    $vueloNuevo->decrement('asientos_disponibles');

    // 5. Actualizamos la reserva
    $reserva->update([
        'vuelo_id' => $request->vuelo_id
    ]);

    return response()->json([
        'mensaje' => 'Cambio de vuelo exitoso',
        'reserva_actualizada' => $reserva
    ], 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // 1. Buscamos la reserva
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(['mensaje' => 'Reserva no encontrada'], 404);
        }

        // 2. Identificamos el vuelo de esa reserva
        $vuelo = $reserva->vuelo;

        // 3. Devolvemos el asiento al avión (Sumamos 1)
        if ($vuelo) {
            $vuelo->increment('asientos_disponibles');
        }

        // 4. Eliminamos la reserva (Cancelamos el ticket)
        $reserva->delete();

        // 5. Respondemos al Frontend
        return response()->json([
            'mensaje' => 'Reserva cancelada exitosamente. El asiento ha sido devuelto al vuelo.',
            'asientos_ahora_disponibles' => $vuelo ? $vuelo->asientos_disponibles : 'N/A'
        ], 200);
    }


    public function restore($id)
    {
        // 1. Buscamos la reserva INCLUSO si está en la     "papelera" (deleted_at no es null)
        $reserva = Reserva::withTrashed()   ->findOrFail($id);

        // 2. Verificamos si la reserva ya está activa (para evitar doble restauración)
        if (!$reserva->trashed()) {
            return response()->json(['mensaje' => 'La reserva   ya se encuentra activa.'], 400);
        }

        // 3. Buscamos el vuelo asociado
        $vuelo = Vuelo::findOrFail($reserva->vuelo_id);

        // 4. CONTROL DE SEGURIDAD: ¿Aún hay asientos? 
        // Puede que mientras la reserva estaba borrada, otros compraron y llenaron el avión.
        if ($vuelo->asientos_disponibles <= 0) {
            return response()->json([
                'error' => 'No es posible restaurar',
                'mensaje' => 'El vuelo ya se encuentra lleno. No hay asientos disponibles para re-asignar.'
            ], 422);
        }

        // 5. RE-OCUPAR EL ASIENTO: Restamos 1 a la disponibilidad
        $vuelo->decrement('asientos_disponibles');

        // 6. RESTAURAR: Limpiamos la columna deleted_at
        $reserva->restore();

        return response()->json([
            'mensaje' => 'Reserva restaurada exitosamente.',
            'vuelo' => $vuelo->codigo_vuelo,
            'asientos_disponibles_restantes' => $vuelo->asientos_disponibles
        ], 200);
    }
}
