<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'reserva_nro' => $this->id,
            'codigo'      => $this->codigo_reserva,
            'asiento'     => $this->asiento,
            'vuelo'       => $this->vuelo_id,
            'pasajero'    => $this->pasajero_id,
            'fecha'       => $this->created_at->format('d-m-Y H:i')
        ];
    }
}
