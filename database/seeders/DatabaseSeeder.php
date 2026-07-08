<?php

namespace Database\Seeders;

use App\Models\DomicilioEntrega;
use App\Models\EntregaDiaria;
use App\Models\Interesado;
use App\Models\Menu;
use App\Models\Persona;
use App\Models\PlanSuscripcion;
use App\Models\SuscripcionUsuario;
use App\Models\User;
use App\Models\Usuario;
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

        $adminPersona = Persona::create([
            'nombre' => 'Admin',
            'apellido' => 'Sistema',
            'telefono' => '3510000000',
        ]);

        Usuario::create([
            'persona_id' => $adminPersona->id,
            'email' => 'admin@viandas.com',
            'password' => bcrypt('admin123'),
            'rol' => 'admin',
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

        $this->call(MenuSeeder::class);

        // Cliente de prueba
        $interesado = Interesado::create([
            'nombre' => 'Cliente',
            'apellido' => 'Prueba',
            'email' => 'cliente@test.com',
            'telefono' => '3511234567',
            'plan_id' => 1,
            'menu_id' => 1,
            'metodo_pago' => 'transferencia',
            'datos_pago' => json_encode(['banco' => 'Nación', 'cbu' => '0000000000000000000001']),
            'estado' => 'aceptado',
        ]);

        $persona = Persona::create([
            'nombre' => 'Cliente',
            'apellido' => 'Prueba',
            'telefono' => '3511234567',
        ]);

        $usuario = Usuario::create([
            'persona_id' => $persona->id,
            'email' => 'cliente@test.com',
            'password' => bcrypt('cliente123'),
            'rol' => 'cliente',
        ]);

        User::create([
            'name' => 'Cliente Prueba',
            'email' => 'cliente@test.com',
            'password' => bcrypt('cliente123'),
        ]);

        $suscripcion = SuscripcionUsuario::create([
            'usuario_id' => $usuario->id,
            'plan_id' => 1,
            'fecha_inicio' => '2026-07-01',
            'fecha_fin' => '2026-12-31',
            'estado' => 'activa',
        ]);

        $domicilio = DomicilioEntrega::create([
            'persona_id' => $persona->id,
            'calle' => 'Av. Colón',
            'numero' => '1234',
            'localidad' => 'Córdoba',
            'es_principal' => true,
        ]);

        $menuFit = Menu::where('nombre', 'Menú Fit Control')->with('viandas')->first();
        if ($menuFit) {
            $diasSemana = ['2026-07-13', '2026-07-14', '2026-07-15', '2026-07-16', '2026-07-17'];
            foreach ($menuFit->viandas as $i => $vianda) {
                EntregaDiaria::create([
                    'suscripcion_id' => $suscripcion->id,
                    'vianda_id' => $vianda->id,
                    'domicilio_id' => $domicilio->id,
                    'fecha_entrega' => $diasSemana[$i] ?? '2026-07-13',
                    'bloque_horario' => 'Mediodía (12:00 - 14:00)',
                    'estado' => 'pendiente',
                ]);
            }
        }
    }
}
