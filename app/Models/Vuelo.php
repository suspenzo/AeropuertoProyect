<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vuelo extends Model
{
    use HasFactory, SoftDeletes;
    //// Seguridad masiva: Protegemos qué campos 
    // se pueden llenar desde un formulario
    protected $fillable = [
        'codigo_vuelo', 
        'nave_id',
        'ruta_id',
        'origen', 
        'destino', 
        'asientos_disponibles',
        'precio',
        'aerolinea_id',
        'fecha_salida', 
        'fecha_llegada'
    ];
    // Un vuelo PERTENECE A una aerolínea
    public function aerolinea()
    {
        return $this->belongsTo(Aerolinea::class);
    }
    // Un vuelo TIENE MUCHOS pasajeros
    public function pasajeros()
    {
    return $this->hasMany(Pasajero::class);
    }
    // Relación: Un vuelo es realizado por una nave física
    public function nave()
    {
        return $this->belongsTo(Nave::class);
    }
    public function ruta()
    {
        return $this->belongsTo(Ruta::class);
    }
}
