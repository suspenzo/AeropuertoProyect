<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PasajeroResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            
            'codigo_vuelo' => $this->vuelo_id,        
            'nombre_completo' => $this->nombre_completo,
            'documento_identidad' => $this->dni_pasaporte, // Suponiendo que usas 'ci'
            'correo' => $this->email
        ];
    }
}
