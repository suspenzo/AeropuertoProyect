<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aerolinea extends Model
{
    use HasFactory, SoftDeletes;

    // Le decimos a Laravel qué campos podemos llenar desde el formulario
    protected $fillable = [
        'nombre',
        'codigo_iata'
    ];

    public function vuelos()
    {
        // Una aerolínea tiene muchos vuelos
        return $this->hasMany(Vuelo::class);
    }

    // Una aerolínea tiene muchos aviones en su flota
    public function naves()
    {
        return $this->hasMany(Nave::class);
    }
}
