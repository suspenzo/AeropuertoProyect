<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Nave extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'aerolinea_id',
        'matricula', 
        'modelo', 
        'capacidad'
    ];

    // Relación: Una nave realiza muchos vuelos
    public function vuelos()
    {
        return $this->hasMany(Vuelo::class);
    }

    // Un avión pertenece a una aerolínea
    public function aerolinea()
    {
        return $this->belongsTo(Aerolinea::class);
    }
}
