<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'origen', 
        'destino', 
        'duracion_estimada_minutos', 
        'distancia_km'
        ];
}
