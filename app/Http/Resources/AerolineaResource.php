<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AerolineaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            
            'nombre'        => $this->nombre,
            'iata'          => $this->codigo_iata, // Usamos el campo real de tu modelo
            // El ?-> evita el error si vuelos es null y ?? 0 pone cero por defecto
        'vuelos_activos' => $this->vuelos ? $this->vuelos->count() : 0,
        ];
    }
}
