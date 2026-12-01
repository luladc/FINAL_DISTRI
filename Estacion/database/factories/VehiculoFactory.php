<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehiculo>
 */
class VehiculoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'placa'   => fake()->bothify('????-###'),
            'tipo_vehiculo'     => fake()->word(),
            'estado'      => fake()->word(),
            'cupo_diario'       => fake()->randomFloat(2, 10, 200),
            'litros_cargados'    =>  fake()->randomFloat(2, 10, 200),
            'saldo_disponible' => fake()->numberBetween(1, 40),
            'ultimo_despacho' => fake()->date('Y-m-d'),
        ];
    }
}
