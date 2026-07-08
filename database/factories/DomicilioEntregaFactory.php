<?php

namespace Database\Factories;

use App\Models\DomicilioEntrega;
use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;

class DomicilioEntregaFactory extends Factory
{
    protected $model = DomicilioEntrega::class;

    public function definition(): array
    {
        return [
            'persona_id' => Persona::factory(),
            'calle' => $this->faker->streetName(),
            'numero' => $this->faker->buildingNumber(),
            'piso_depto' => $this->faker->optional(0.7)->bothify('#?'), // 70% de probabilidad de tener depto[cite: 1]
            'localidad' => $this->faker->city(),
            'indicaciones' => $this->faker->optional()->sentence(),
            'es_principal' => 1,
        ];
    }
}