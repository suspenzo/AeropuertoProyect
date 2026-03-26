<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pasajero extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vuelo_id',
        'nombre_completo',
        'dni_pasaporte',
        'email'
    ];

    // Un pasajero pertenece a un vuelo
    public function vuelo()
    {
    return $this->belongsTo(Vuelo::class);
    }
}
