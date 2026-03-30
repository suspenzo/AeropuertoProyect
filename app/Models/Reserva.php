<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'vuelo_id',
        'pasajero_id',
        'codigo_reserva', 
        'asiento', 'estado'
    ];
}
