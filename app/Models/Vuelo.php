<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vuelo extends Model
{
    use HasFactory, SoftDeletes;
    //// Seguridad masiva: Protegemos qué campos 
    // se pueden llenar desde un formulario
    protected $appends = ['estado_logistico'];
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
        'fecha_llegada',
        'estado'
    ];

    public function getEstadoLogisticoAttribute()
    {
        $ahora = Carbon::now();
        $salida = Carbon::parse($this->fecha_salida);
        $llegada = Carbon::parse($this->fecha_llegada);

        // Si el estado fue marcado manualmente como "Cancelado" o "Retrasado", respetamos eso
        if (in_array($this->estado, ['Cancelado', 'Retrasado'])) {
            return $this->estado;
        }

        if ($ahora->lt($salida)) {
            return 'Programado';
        }

        if ($ahora->between($salida, $llegada)) {
            return 'En Vuelo';
            }

        return 'Aterrizado';
    }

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
