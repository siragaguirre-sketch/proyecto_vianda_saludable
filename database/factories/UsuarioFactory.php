<?php

namespace Database\Factories;

use App\Models\Usuario;
use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition(): array
    {
        return [
            'persona_id' => Persona::factory(), // Crea una persona automáticamente si no se le pasa una
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password123'), // Contraseña genérica[cite: 1]
            'rol' => $this->faker->randomElement(['cliente', 'repartidor']),
        ];
    }
}