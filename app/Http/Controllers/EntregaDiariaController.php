<?php

namespace App\Http\Controllers;

use App\Models\DomicilioEntrega;
use App\Models\EntregaDiaria;
use App\Models\SuscripcionUsuario;
use App\Models\Vianda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EntregaDiariaController extends Controller
{
    public function index(): View
    {
        $entregas = EntregaDiaria::with('suscripcion.usuario.persona', 'vianda', 'domicilio')->paginate(10);
        return view('entregas_diarias.index', compact('entregas'));
    }

    public function create(): View
    {
        $suscripciones = SuscripcionUsuario::with('usuario.persona')->where('estado', 'Activa')->get();
        $viandas = Vianda::all();
        $domicilios = DomicilioEntrega::all();
        return view('entregas_diarias.create', compact('suscripciones', 'viandas', 'domicilios'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'suscripcion_id' => 'required|exists:suscripciones_usuarios,id',
            'vianda_id' => 'required|exists:viandas,id',
            'domicilio_id' => 'required|exists:domicilios_entrega,id',
            'fecha_entrega' => 'required|date',
            'bloque_horario' => 'nullable|string|max:50',
            'estado' => 'nullable|string|max:20',
            'notas_repartidor' => 'nullable|string',
        ]);

        EntregaDiaria::create($validated);

        return redirect()->route('entregas-diarias.index')->with('success', 'Entrega creada correctamente.');
    }

    public function show(EntregaDiaria $entregasDiaria): View
    {
        $entregasDiaria->load('suscripcion.usuario.persona', 'suscripcion.plan', 'vianda', 'domicilio');
        return view('entregas_diarias.show', compact('entregasDiaria'));
    }

    public function edit(EntregaDiaria $entregasDiaria): View
    {
        $suscripciones = SuscripcionUsuario::with('usuario.persona')->where('estado', 'Activa')->get();
        $viandas = Vianda::all();
        $domicilios = DomicilioEntrega::all();
        return view('entregas_diarias.edit', compact('entregasDiaria', 'suscripciones', 'viandas', 'domicilios'));
    }

    public function update(Request $request, EntregaDiaria $entregasDiaria): RedirectResponse
    {
        $validated = $request->validate([
            'suscripcion_id' => 'required|exists:suscripciones_usuarios,id',
            'vianda_id' => 'required|exists:viandas,id',
            'domicilio_id' => 'required|exists:domicilios_entrega,id',
            'fecha_entrega' => 'required|date',
            'bloque_horario' => 'nullable|string|max:50',
            'estado' => 'nullable|string|max:20',
            'notas_repartidor' => 'nullable|string',
        ]);

        $entregasDiaria->update($validated);

        return redirect()->route('entregas-diarias.index')->with('success', 'Entrega actualizada correctamente.');
    }

    public function destroy(EntregaDiaria $entregasDiaria): RedirectResponse
    {
        $entregasDiaria->delete();
        return redirect()->route('entregas-diarias.index')->with('success', 'Entrega eliminada correctamente.');
    }
}
