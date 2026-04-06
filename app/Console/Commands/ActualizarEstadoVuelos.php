<?php

namespace App\Console\Commands;
use Carbon\Carbon;
use App\Models\Vuelo;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:actualizar-estado-vuelos')]
#[Description('Command description')]
class ActualizarEstadoVuelos extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $ahora = Carbon::now();

        // Vuelos que deberían estar volando
        Vuelo::where('estado', 'Programado')
            ->where('fecha_salida', '<=', $ahora)
            ->update(['estado' => 'En Vuelo']);

        // Vuelos que ya deberían haber llegado
        Vuelo::where('estado', 'En Vuelo')
            ->where('fecha_llegada', '<=', $ahora)
            ->update(['estado' => 'Aterrizado']);

        $this->info('Logística de vuelos actualizada    correctamente.');
    }   
}
