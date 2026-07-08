<?php

namespace Database\Seeders;

use App\Models\PlanSuscripcion;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@viandas.com',
            'password' => bcrypt('admin123'),
        ]);

        PlanSuscripcion::create([
            'nombre' => 'Plan Semanal',
            'frecuencia_dias' => 7,
            'cantidad_viandas' => 5,
            'precio' => 25000.00,
        ]);

        PlanSuscripcion::create([
            'nombre' => 'Plan Bisemanal',
            'frecuencia_dias' => 15,
            'cantidad_viandas' => 10,
            'precio' => 45000.00,
        ]);

        PlanSuscripcion::create([
            'nombre' => 'Plan Mensual',
            'frecuencia_dias' => 30,
            'cantidad_viandas' => 20,
            'precio' => 80000.00,
        ]);
    }
}
