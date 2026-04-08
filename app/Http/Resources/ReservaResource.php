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
            'vuelo'       => [
                'identificador' => $this->vuelo->id,
                'codigo' => $this->vuelo->codigo_vuelo ?? 'N/A',
                'ruta' => ($this->vuelo->origen ?? '??') . ' - ' . ($this->vuelo->destino ?? '??'),
                'precio' => ($this->vuelo->precio ?? 0) . ' Bs.',
            ],
            'pasajero' => [
                'identificador' => $this->pasajero->id,
                'nombre' => $this->pasajero->nombre_completo ?? 'N/A',
                'documento' => $this->pasajero->dni_pasaporte ?? 'N/A',
            ],
            'fecha_reserva'       => $this->created_at->format('d-m-Y H:i'),
            'estado'              => $this->estado
        ];
    }
}
