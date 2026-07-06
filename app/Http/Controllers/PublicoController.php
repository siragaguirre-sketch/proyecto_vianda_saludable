<?php

namespace App\Http\Controllers;

use App\Models\PlanSuscripcion;
use App\Models\Vianda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicoController extends Controller
{
    public function inicio(): View
    {
        $viandas = Vianda::with('tagsNutricionales')->inRandomOrder()->take(4)->get();
        $planes = PlanSuscripcion::all();
        return view('publico.inicio', compact('viandas', 'planes'));
    }

    public function catalogo(): View
    {
        $viandas = Vianda::with('tagsNutricionales')->paginate(9);
        return view('publico.catalogo', compact('viandas'));
    }

    public function registro(): View
    {
        $planes = PlanSuscripcion::all();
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

        // Guardar en sesión o enviar email (por ahora solo mensaje de éxito)
        session()->flash('success', 'Gracias por tu interés, ' . $validated['nombre'] . '. Te contactaremos pronto.');

        return redirect()->route('publico.registro');
    }
}
