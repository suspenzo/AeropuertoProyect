<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NaveResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'matricula' => strtoupper($this->matricula),
            'modelo_avion' => $this->modelo,
            'capacidad_maxima' => $this->capacidad,
            'aerolinea' => [
                'id' => $this->aerolinea_id,
                'nombre' => $this->aerolinea->nombre ?? 'Pendiente de asignar',
            ],
            
            // Esto es un bonus para tu proyecto: ¿cuántos vuelos tiene este avión asignados?
            'total_vuelos' => $this->vuelos()->count(),
            'registrado' => $this->created_at->format('d/m/Y'),
        ];
    }
}
