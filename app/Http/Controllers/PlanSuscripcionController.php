<?php

namespace App\Http\Controllers;

use App\Models\PlanSuscripcion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanSuscripcionController extends Controller
{
    public function index(): View
    {
        $planes = PlanSuscripcion::paginate(10);
        return view('planes_suscripcion.index', compact('planes'));
    }

    public function create(): View
    {
        return view('planes_suscripcion.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'frecuencia_dias' => 'required|integer|min:1',
            'cantidad_viandas' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0',
        ]);

        PlanSuscripcion::create($validated);

        return redirect()->route('planes-suscripcion.index')->with('success', 'Plan creado correctamente.');
    }

    public function show(PlanSuscripcion $planSuscripcion): View
    {
        $planSuscripcion->load('suscripciones.usuario.persona');
        return view('planes_suscripcion.show', compact('planSuscripcion'));
    }

    public function edit(PlanSuscripcion $planSuscripcion): View
    {
        return view('planes_suscripcion.edit', compact('planSuscripcion'));
    }

    public function update(Request $request, PlanSuscripcion $planSuscripcion): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'frecuencia_dias' => 'required|integer|min:1',
            'cantidad_viandas' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0',
        ]);

        $planSuscripcion->update($validated);

        return redirect()->route('planes-suscripcion.index')->with('success', 'Plan actualizado correctamente.');
    }

    public function destroy(PlanSuscripcion $planSuscripcion): RedirectResponse
    {
        $planSuscripcion->delete();
        return redirect()->route('planes-suscripcion.index')->with('success', 'Plan eliminado correctamente.');
    }
}
