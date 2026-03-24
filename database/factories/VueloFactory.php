<?php

namespace Database\Factories;

use App\Models\Vuelo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vuelo>
 */
class VueloFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo_vuelo' => fake()->bothify('V-####'), // Ejemplo: V-4921
            'origen' => fake()->city(),
            'destino' => fake()->city(),
            'asientos_disponibles' => fake()->numberBetween(50, 200), // Número aleatorio entre 50 y 200
            'precio' => fake()->randomFloat(2, 100, 1000),
        ];
    }
}
