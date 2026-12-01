<?php

namespace Database\Factories;
use App\Models\Vehiculo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Despacho>
 */
class DespachoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehiculo_placa'   => Vehiculo::factory(),
            'cod'     => fake()->uuid(),
            'estacion'      => fake()->word(),
            'tipo_combustible'       => fake()->randomElement(['especial','diesel']),
            'litros'    =>  fake()->randomFloat(2, 10, 200),
            'monto' => fake()->randomFloat(2,10,200),
            'hora' => fake()->time('H:i'),
            'fecha' => fake()->date('Y-m-d'),
        ];
    }
}
