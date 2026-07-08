<?php

namespace App\Http\Controllers;

use App\Models\Interesado;
use App\Models\Menu;
use App\Models\PlanSuscripcion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicoController extends Controller
{
    public function inicio(): View
    {
        $menus = Menu::withCount('viandas')->orderBy('id', 'desc')->take(4)->get();
        $planes = PlanSuscripcion::take(3)->get();
        return view('publico.inicio', compact('menus', 'planes'));
    }

    public function catalogo(): View
    {
        $menus = Menu::withCount('viandas')->paginate(9);
        return view('publico.catalogo', compact('menus'));
    }

    public function menu(Menu $menu): View
    {
        $menu->load(['menuViandas.vianda.tagsNutricionales']);
        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

        $agrupado = [];
        foreach ($dias as $dia) {
            $items = $menu->menuViandas->where('dia_semana', $dia);
            if ($items->count()) {
                $agrupado[$dia] = $items;
            }
        }

        return view('publico.menu', compact('menu', 'agrupado'));
    }

    public function nosotros(): View
    {
        return view('publico.nosotros');
    }

    public function registro(): View
    {
        $planes = PlanSuscripcion::take(3)->get();
        return view('publico.registro', compact('planes'));
    }

    public function registrarInteres(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'telefono' => 'nullable|string|max:30',
            'plan_id' => 'nullable|exists:planes_suscripcion,id',
            'mensaje' => 'nullable|string|max:500',
        ]);

        Interesado::create($validated);

        session()->flash('success', 'Gracias por tu interés, ' . $validated['nombre'] . '. Te contactaremos pronto.');

        return redirect()->route('publico.registro');
    }
}
