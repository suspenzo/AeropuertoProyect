<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VueloResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Aquí es donde sucede la magia del "Desacoplamiento"
        return [
            'id' => $this->id,
            
            'nro_vuelo' => $this->codigo_vuelo,
            'itinerario'       => strtoupper($this->origen) . " - " . strtoupper($this->destino),
            'precio_ticket' => $this->precio . ' Bs.',
            'asientos_libres' => $this->asientos_disponibles,
            
            // Podemos incluir la aerolínea de forma limpia
            'avion' => [
                'matricula' => $this->nave->matricula ?? 'Sin avión asignado',
                'modelo' => $this->nave->modelo ?? 'N/A',
            ],
            'aerolinea_nombre' => $this->nave->aerolinea->codigo_iata ?? 'N/A',
            
            'fecha_salida' => $this->fecha_salida,
            // Relación con Pasajeros (Si tienes la relación definida en el modelo Vuelo)
            'lista_pasajeros'  => PasajeroResource::collection($this->whenLoaded('pasajeros')),
            'disponibilidad'   => $this->asientos_disponibles > 0 ? "ASIENTOS LIBRES" : "VUELO LLENO"
    
        ];
    }
}
