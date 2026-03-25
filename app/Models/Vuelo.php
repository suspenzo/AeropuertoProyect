<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vuelo extends Model
{
    use HasFactory;
    //// Seguridad masiva: Protegemos qué campos 
    // se pueden llenar desde un formulario
    protected $fillable = [
        'codigo_vuelo', 
        'origen', 
        'destino', 
        'asientos_disponibles',
        'precio',
        'aerolinea_id'
    ];
    // Dentro de la clase Vuelo
    public function aerolinea()
    {
        return $this->belongsTo(Aerolinea::class);
    }
}
