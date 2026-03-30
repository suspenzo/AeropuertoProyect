<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nave;
use App\Http\Resources\NaveResource;
use Illuminate\Http\Request;

class NaveController extends Controller
{
    public function index() {
        return NaveResource::collection(Nave::all());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'aerolinea_id' => 'required|exists:aerolineas,id', // Validamos que la aerolínea exista
            'matricula' => 'required|unique:naves,matricula|max:10',
            'modelo' => 'required|string',
            'capacidad' => 'required|integer|min:1'
        ]);

        $nave = Nave::create($data);
        return new NaveResource($nave);
    }

    public function show(Nave $nave) {
        return new NaveResource($nave);
    }

    public function update(Request $request, Nave $nave) {
        $data = $request->validate([
            'matricula' => "nullable|unique:naves,matricula,{$nave->id}|max:10",
            'modelo' => 'nullable|string',
            'capacidad' => 'nullable|integer'
        ]);

        $nave->update($data);
        return new NaveResource($nave);
    }

    public function destroy(Nave $nave) {
        $nave->delete();
        return response()->json(['mensaje' => 'Avión retirado de la flota'], 200);
    }
}
