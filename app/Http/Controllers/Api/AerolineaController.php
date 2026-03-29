<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aerolinea;
use Illuminate\Http\Request;
use App\Http\Resources\AerolineaResource;

class AerolineaController extends Controller
{
    // GET: Listar todas las aerolíneas
    public function index()
    {
        $aerolineas = Aerolinea::all();
        return AerolineaResource::collection($aerolineas);
    }

    // POST: Crear una nueva aerolínea
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'   => 'required|string|unique:aerolineas,nombre',
            'codigo_iata' => 'required|string|unique:aerolineas,codigo_iata'
        ]);

        $aerolinea = Aerolinea::create($datos);

        return response()->json([
            'mensaje' => 'Aerolinea registrado con éxito',
            'data' => new AerolineaResource($aerolinea)
        ], 201); // 201 Created
    }

    // GET {id}: Ver una sola aerolínea
    public function show(Aerolinea $aerolinea)
    {
        
    }

    // PUT {id}: Actualizar datos
    public function update(Request $request, Aerolinea $aerolinea)
    {
        $datos = $request->validate([
            'nombre'      => 'sometimes|string|unique:aerolineas,nombre,' . $aerolinea->id,
            'codigo_iata' => 'sometimes|string|max:3|unique:aerolineas,codigo_iata,' . $aerolinea->id
        ]);

        $aerolinea->update($datos);

        return response()->json([
            'mensaje' => 'Aerolínea actualizada',
            'data' => new AerolineaResource($aerolinea)
        ], 200);
    }

    // DELETE {id}: Eliminar
    public function destroy(Aerolinea $aerolinea)
    {
        $aerolinea->delete();
        return response()->json([
            'message' => 'Aerolínea eliminada'
        ],200);
    }
}
