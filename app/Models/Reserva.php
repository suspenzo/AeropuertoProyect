<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'vuelo_id',
        'pasajero_id',
        'codigo_reserva', 
        'asiento', 
        'estado'
    ];
    protected $dates = ['deleted_at'];

    // Una reserva pertenece a un pasajero
    public function pasajero()
    {
        return $this->belongsTo(Pasajero::class);
    }

    // Una reserva pertenece a un vuelo
    public function vuelo()
    {
        return $this->belongsTo(Vuelo::class);
    }
}
