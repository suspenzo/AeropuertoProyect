<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aerolinea extends Model
{
    use HasFactory;

    // Le decimos a Laravel qué campos podemos llenar desde el formulario
    protected $fillable = [
        'nombre',
        'codigo_iata'
    ];
}
