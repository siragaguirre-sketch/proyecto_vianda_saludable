<?php

namespace Database\Seeders;

use App\Models\IngredienteVianda;
use App\Models\Menu;
use App\Models\TagNutricional;
use App\Models\Vianda;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'Alta Proteína' => TagNutricional::updateOrCreate(
                ['nombre' => 'Alta Proteína'],
                ['descripcion' => 'Rico en proteínas']
            ),
            'Bajas Calorías' => TagNutricional::updateOrCreate(
                ['nombre' => 'Bajas Calorías'],
                ['descripcion' => 'Menos de 400 calorías por porción']
            ),
            'Vegetariano' => TagNutricional::updateOrCreate(
                ['nombre' => 'Vegetariano'],
                ['descripcion' => 'Sin carne pero puede incluir lácteos y huevos']
            ),
            'Sin TACC' => TagNutricional::updateOrCreate(
                ['nombre' => 'Sin TACC'],
                ['descripcion' => 'Libre de trigo, avena, cebada y centeno']
            ),
            'Sin Lactosa' => TagNutricional::updateOrCreate(
                ['nombre' => 'Sin Lactosa'],
                ['descripcion' => 'Libre de lácteos']
            ),
            'Vegano' => TagNutricional::updateOrCreate(
                ['nombre' => 'Vegano'],
                ['descripcion' => 'Sin ingredientes de origen animal']
            ),
            'Sin Azúcar' => TagNutricional::updateOrCreate(
                ['nombre' => 'Sin Azúcar'],
                ['descripcion' => 'Sin azúcares añadidos']
            ),
            'Integral' => TagNutricional::updateOrCreate(
                ['nombre' => 'Integral'],
                ['descripcion' => 'Elaborado con harinas o granos integrales']
            ),
        ];

        // Viandas by nombre (updateOrCreate avoids duplicates)
        $viandasData = [
            ['nombre' => 'Pechuga Grillé con Calabaza', 'descripcion' => 'Pechuga de pollo a la plancha con puré rústico de calabaza y hongo portobello.', 'calorias' => 420, 'stock_disponible' => 50, 'precio_unitario' => 5500.00],
            ['nombre' => 'Salmón con Espárragos', 'descripcion' => 'Filete de salmón rosado al horno acompañado de espárragos trigueros saltados.', 'calorias' => 480, 'stock_disponible' => 40, 'precio_unitario' => 7200.00],
            ['nombre' => 'Wok de Pollo y Vegetales', 'descripcion' => 'Tiras de pollo con mix de vegetales (morrón, zucchini, zanahoria) y sésamo.', 'calorias' => 390, 'stock_disponible' => 60, 'precio_unitario' => 5200.00],
            ['nombre' => 'Hamburguesa de Ternera Light', 'descripcion' => 'Hamburguesa magra al plato con ensalada de hojas verdes, cherrys y palta.', 'calorias' => 450, 'stock_disponible' => 55, 'precio_unitario' => 5400.00],
            ['nombre' => 'Cazuela de Pollo con Hongos', 'descripcion' => 'Dados de pollo cocidos lentamente con champiñones y daditos de zanahoria.', 'calorias' => 410, 'stock_disponible' => 45, 'precio_unitario' => 5500.00],
            ['nombre' => 'Risotto de Hongos Integral', 'descripcion' => 'Arroz integral cremoso con variedad de champiñones y un toque de parmesano.', 'calorias' => 460, 'stock_disponible' => 35, 'precio_unitario' => 5100.00],
            ['nombre' => 'Milanesa de Berenjena con Puré', 'descripcion' => 'Milanesa de berenjena al horno con puré de papas al oliva.', 'calorias' => 430, 'stock_disponible' => 40, 'precio_unitario' => 4800.00],
            ['nombre' => 'Curry de Garbanzos y Espinaca', 'descripcion' => 'Garbanzos cocidos en leche de coco ligera y curry, acompañado de arroz basmati.', 'calorias' => 490, 'stock_disponible' => 50, 'precio_unitario' => 5000.00],
            ['nombre' => 'Tarta Veggie de Calabaza', 'descripcion' => 'Tarta individual de calabaza, choclo y queso descremado con masa integral.', 'calorias' => 380, 'stock_disponible' => 45, 'precio_unitario' => 4600.00],
            ['nombre' => 'Lasagna de Vegetales', 'descripcion' => 'Capas de berenjena, zucchini y espinaca con salsa fileto casera y muzzarella.', 'calorias' => 440, 'stock_disponible' => 30, 'precio_unitario' => 5300.00],
            ['nombre' => 'Pastel de Papas Light', 'descripcion' => 'Clásico pastel de carne vacuna magra y puré de papas gratinado con queso light.', 'calorias' => 520, 'stock_disponible' => 65, 'precio_unitario' => 5300.00],
            ['nombre' => 'Tallarines Integrales con Pollo', 'descripcion' => 'Pasta integral con dados de pollo, brócoli y salsa de tomates naturales.', 'calorias' => 540, 'stock_disponible' => 50, 'precio_unitario' => 5100.00],
            ['nombre' => 'Bife de Cuadril con Batatas', 'descripcion' => 'Corte de carne magra asada con batatas rústicas al romero.', 'calorias' => 560, 'stock_disponible' => 40, 'precio_unitario' => 5800.00],
            ['nombre' => 'Filet de Merluza a la Romana', 'descripcion' => 'Filet de merluza al horno con jardinera de vegetales al vapor.', 'calorias' => 410, 'stock_disponible' => 45, 'precio_unitario' => 4900.00],
            ['nombre' => 'Cerdo a la Mostaza con Puré', 'descripcion' => 'Solomillo de cerdo con salsa ligera de mostaza y puré de manzanas.', 'calorias' => 510, 'stock_disponible' => 35, 'precio_unitario' => 5600.00],
        ];

        $viandas = [];
        foreach ($viandasData as $data) {
            $viandas[$data['nombre']] = Vianda::updateOrCreate(
                ['nombre' => $data['nombre']],
                $data
            );
        }

        // Sync tags
        $tagSync = [
            'Pechuga Grillé con Calabaza' => ['Alta Proteína', 'Sin TACC'],
            'Salmón con Espárragos' => ['Alta Proteína', 'Sin Lactosa', 'Sin Azúcar'],
            'Wok de Pollo y Vegetales' => ['Alta Proteína', 'Sin TACC'],
            'Hamburguesa de Ternera Light' => ['Alta Proteína', 'Sin TACC'],
            'Cazuela de Pollo con Hongos' => ['Alta Proteína', 'Sin TACC'],
            'Risotto de Hongos Integral' => ['Vegetariano', 'Integral'],
            'Milanesa de Berenjena con Puré' => ['Vegetariano', 'Bajas Calorías'],
            'Curry de Garbanzos y Espinaca' => ['Vegano', 'Integral'],
            'Tarta Veggie de Calabaza' => ['Vegetariano', 'Bajas Calorías', 'Integral'],
            'Lasagna de Vegetales' => ['Vegetariano'],
            'Pastel de Papas Light' => ['Alta Proteína'],
            'Tallarines Integrales con Pollo' => ['Alta Proteína', 'Integral'],
            'Bife de Cuadril con Batatas' => ['Alta Proteína', 'Sin Lactosa'],
            'Filet de Merluza a la Romana' => ['Alta Proteína', 'Sin Lactosa', 'Bajas Calorías'],
            'Cerdo a la Mostaza con Puré' => ['Alta Proteína', 'Sin Lactosa'],
        ];

        foreach ($tagSync as $viandaName => $tagNames) {
            $viandas[$viandaName]->tagsNutricionales()->sync(
                collect($tagNames)->map(fn($name) => $tags[$name]->id)
            );
        }

        // Ingredients by vianda + food_id (delete old, re-insert)
        IngredienteVianda::whereIn('vianda_id', collect($viandas)->pluck('id'))->delete();

        $ingredientes = [
            [$viandas['Pechuga Grillé con Calabaza']->id, 'pollo', 'Pechuga de pollo', 165, 31, 3.6, 0, 200, 'g'],
            [$viandas['Pechuga Grillé con Calabaza']->id, 'calabaza', 'Calabaza', 80, 2, 0.5, 18, 200, 'g'],
            [$viandas['Pechuga Grillé con Calabaza']->id, 'portobello', 'Portobello', 30, 3, 0.5, 4, 80, 'g'],
            [$viandas['Salmón con Espárragos']->id, 'salmon', 'Salmón rosado', 280, 25, 18, 0, 180, 'g'],
            [$viandas['Salmón con Espárragos']->id, 'esparragos', 'Espárragos trigueros', 40, 4, 0.5, 8, 150, 'g'],
            [$viandas['Wok de Pollo y Vegetales']->id, 'pollo', 'Tiras de pollo', 165, 31, 3.6, 0, 150, 'g'],
            [$viandas['Wok de Pollo y Vegetales']->id, 'morron', 'Morrón', 20, 1, 0, 5, 80, 'g'],
            [$viandas['Wok de Pollo y Vegetales']->id, 'zucchini', 'Zucchini', 15, 1, 0, 3, 80, 'g'],
            [$viandas['Wok de Pollo y Vegetales']->id, 'zanahoria', 'Zanahoria', 25, 1, 0, 6, 60, 'g'],
            [$viandas['Wok de Pollo y Vegetales']->id, 'sesamo', 'Sésamo', 20, 1, 1.5, 1, 10, 'g'],
            [$viandas['Hamburguesa de Ternera Light']->id, 'carne', 'Carne vacuna magra', 200, 28, 9, 0, 180, 'g'],
            [$viandas['Hamburguesa de Ternera Light']->id, 'hojas_verdes', 'Hojas verdes', 10, 1, 0, 2, 50, 'g'],
            [$viandas['Hamburguesa de Ternera Light']->id, 'cherrys', 'Tomates cherry', 15, 0.5, 0, 3, 80, 'g'],
            [$viandas['Hamburguesa de Ternera Light']->id, 'palta', 'Palta', 80, 1, 7, 4, 60, 'g'],
            [$viandas['Cazuela de Pollo con Hongos']->id, 'pollo', 'Dados de pollo', 165, 31, 3.6, 0, 180, 'g'],
            [$viandas['Cazuela de Pollo con Hongos']->id, 'champinones', 'Champiñones', 20, 3, 0.5, 3, 100, 'g'],
            [$viandas['Cazuela de Pollo con Hongos']->id, 'zanahoria', 'Zanahoria', 25, 1, 0, 6, 80, 'g'],
            [$viandas['Risotto de Hongos Integral']->id, 'arroz', 'Arroz integral', 170, 5, 1.5, 36, 200, 'g'],
            [$viandas['Risotto de Hongos Integral']->id, 'champinones', 'Variedad de champiñones', 50, 4, 0.5, 8, 120, 'g'],
            [$viandas['Risotto de Hongos Integral']->id, 'parmesano', 'Parmesano', 80, 7, 5, 1, 30, 'g'],
            [$viandas['Milanesa de Berenjena con Puré']->id, 'berenjena', 'Berenjena', 25, 1, 0, 6, 200, 'g'],
            [$viandas['Milanesa de Berenjena con Puré']->id, 'papa', 'Puré de papas', 150, 3, 4, 28, 200, 'g'],
            [$viandas['Curry de Garbanzos y Espinaca']->id, 'garbanzos', 'Garbanzos', 180, 10, 3, 30, 150, 'g'],
            [$viandas['Curry de Garbanzos y Espinaca']->id, 'coco', 'Leche de coco ligera', 60, 1, 5, 3, 80, 'ml'],
            [$viandas['Curry de Garbanzos y Espinaca']->id, 'arroz', 'Arroz basmati', 160, 4, 0.5, 35, 150, 'g'],
            [$viandas['Curry de Garbanzos y Espinaca']->id, 'espinaca', 'Espinaca', 20, 2, 0.5, 3, 60, 'g'],
            [$viandas['Tarta Veggie de Calabaza']->id, 'calabaza', 'Calabaza', 80, 2, 0.5, 18, 150, 'g'],
            [$viandas['Tarta Veggie de Calabaza']->id, 'choclo', 'Choclo', 60, 2, 1, 12, 60, 'g'],
            [$viandas['Tarta Veggie de Calabaza']->id, 'queso', 'Queso descremado', 70, 6, 4, 2, 50, 'g'],
            [$viandas['Tarta Veggie de Calabaza']->id, 'masa', 'Masa integral', 150, 5, 4, 28, 80, 'g'],
            [$viandas['Lasagna de Vegetales']->id, 'berenjena', 'Berenjena', 25, 1, 0, 6, 120, 'g'],
            [$viandas['Lasagna de Vegetales']->id, 'zucchini', 'Zucchini', 15, 1, 0, 3, 120, 'g'],
            [$viandas['Lasagna de Vegetales']->id, 'espinaca', 'Espinaca', 20, 2, 0.5, 3, 80, 'g'],
            [$viandas['Lasagna de Vegetales']->id, 'tomate', 'Salsa fileto', 30, 1, 0.5, 6, 100, 'ml'],
            [$viandas['Lasagna de Vegetales']->id, 'muzzarella', 'Muzzarella', 80, 7, 6, 1, 80, 'g'],
            [$viandas['Pastel de Papas Light']->id, 'carne', 'Carne vacuna magra', 200, 28, 9, 0, 200, 'g'],
            [$viandas['Pastel de Papas Light']->id, 'papa', 'Puré de papas', 150, 3, 4, 28, 200, 'g'],
            [$viandas['Pastel de Papas Light']->id, 'queso', 'Queso light', 40, 4, 2, 1, 30, 'g'],
            [$viandas['Tallarines Integrales con Pollo']->id, 'pasta', 'Pasta integral', 210, 8, 2, 42, 200, 'g'],
            [$viandas['Tallarines Integrales con Pollo']->id, 'pollo', 'Dados de pollo', 80, 15, 2, 0, 100, 'g'],
            [$viandas['Tallarines Integrales con Pollo']->id, 'brocoli', 'Brócoli', 30, 2.5, 0.5, 6, 80, 'g'],
            [$viandas['Tallarines Integrales con Pollo']->id, 'tomate', 'Tomates naturales', 20, 1, 0, 4, 100, 'g'],
            [$viandas['Bife de Cuadril con Batatas']->id, 'carne', 'Cuadril magro', 250, 35, 12, 0, 200, 'g'],
            [$viandas['Bife de Cuadril con Batatas']->id, 'batata', 'Batatas', 110, 2, 0, 26, 200, 'g'],
            [$viandas['Bife de Cuadril con Batatas']->id, 'romero', 'Romero fresco', 1, 0, 0, 0, 5, 'g'],
            [$viandas['Filet de Merluza a la Romana']->id, 'merluza', 'Filet de merluza', 150, 25, 5, 0, 180, 'g'],
            [$viandas['Filet de Merluza a la Romana']->id, 'jardinera', 'Jardinera de vegetales', 40, 2, 0.5, 8, 150, 'g'],
            [$viandas['Cerdo a la Mostaza con Puré']->id, 'cerdo', 'Solomillo de cerdo', 180, 28, 7, 0, 180, 'g'],
            [$viandas['Cerdo a la Mostaza con Puré']->id, 'mostaza', 'Salsa ligera de mostaza', 15, 1, 1, 1, 30, 'ml'],
            [$viandas['Cerdo a la Mostaza con Puré']->id, 'manzana', 'Puré de manzanas', 60, 0.5, 0, 15, 100, 'g'],
        ];

        foreach ($ingredientes as $ing) {
            IngredienteVianda::create([
                'vianda_id' => $ing[0],
                'food_id' => $ing[1],
                'food_name' => $ing[2],
                'calorias' => $ing[3],
                'proteinas' => $ing[4],
                'grasas' => $ing[5],
                'carbohidratos' => $ing[6],
                'cantidad' => $ing[7],
                'unidad' => $ing[8],
            ]);
        }

        // 3 menus
        $menusData = [
            [
                'nombre' => 'Menú Fit Control',
                'descripcion' => 'Platos equilibrados, bajos en carbohidratos simples y altos en proteínas magras.',
                'imagen' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=800&q=80',
                'fecha_inicio' => '2026-07-01',
                'fecha_fin' => '2026-12-31',
                'viandas' => [
                    'Lunes' => 'Pechuga Grillé con Calabaza',
                    'Martes' => 'Salmón con Espárragos',
                    'Miércoles' => 'Wok de Pollo y Vegetales',
                    'Jueves' => 'Hamburguesa de Ternera Light',
                    'Viernes' => 'Cazuela de Pollo con Hongos',
                ],
            ],
            [
                'nombre' => 'Menú Veggie Balance',
                'descripcion' => 'Opciones 100% vegetarianas ricas en legumbres, vegetales de estación y cereales integrales.',
                'imagen' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800&q=80',
                'fecha_inicio' => '2026-07-01',
                'fecha_fin' => '2026-12-31',
                'viandas' => [
                    'Lunes' => 'Risotto de Hongos Integral',
                    'Martes' => 'Milanesa de Berenjena con Puré',
                    'Miércoles' => 'Curry de Garbanzos y Espinaca',
                    'Jueves' => 'Tarta Veggie de Calabaza',
                    'Viernes' => 'Lasagna de Vegetales',
                ],
            ],
            [
                'nombre' => 'Menú Ejecutivo Saludable',
                'descripcion' => 'Comidas caseras versionadas de forma saludable para mantener la energía durante la jornada.',
                'imagen' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&q=80',
                'fecha_inicio' => '2026-07-01',
                'fecha_fin' => '2026-12-31',
                'viandas' => [
                    'Lunes' => 'Pastel de Papas Light',
                    'Martes' => 'Tallarines Integrales con Pollo',
                    'Miércoles' => 'Bife de Cuadril con Batatas',
                    'Jueves' => 'Filet de Merluza a la Romana',
                    'Viernes' => 'Cerdo a la Mostaza con Puré',
                ],
            ],
        ];

        foreach ($menusData as $data) {
            $viandasDelMenu = $data['viandas'];
            unset($data['viandas']);

            $menu = Menu::updateOrCreate(
                ['nombre' => $data['nombre']],
                $data
            );

            // Sync pivot: detach old, attach new
            $menu->viandas()->detach();
            foreach ($viandasDelMenu as $dia => $viandaName) {
                $menu->viandas()->attach($viandas[$viandaName]->id, [
                    'dia_semana' => $dia,
                    'tipo_comida' => 'Almuerzo',
                ]);
            }
        }
    }
}
