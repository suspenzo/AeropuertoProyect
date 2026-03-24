<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vuelo; // Importante para que PHP sepa qué es un "Vuelo"

class VueloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vuelo manual 1 con los nombres correctos
        Vuelo::create([
            'codigo_vuelo' => 'V-1001',
            'origen' => 'Santa Cruz',
            'destino' => 'La Paz',
            'asientos_disponibles' => 150,
            'precio' => 450.00
        ]);

        // Vuelo manual 2 con los nombres correctos
        Vuelo::create([
            'codigo_vuelo' => 'V-1002',
            'origen' => 'Cochabamba',
            'destino' => 'Tarija',
            'asientos_disponibles' => 80,
            'precio' => 380.50
        ]);

        // La magia de tu docente: 50 vuelos aleatorios
        Vuelo::factory()->count(50)->create();
    }
}
