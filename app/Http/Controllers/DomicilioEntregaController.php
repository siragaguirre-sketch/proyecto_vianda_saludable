<?php

namespace App\Http\Controllers;

use App\Models\DomicilioEntrega;
use App\Models\Persona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DomicilioEntregaController extends Controller
{
    public function index(): View
    {
        $domicilios = DomicilioEntrega::with('persona')->paginate(10);
        return view('domicilios_entrega.index', compact('domicilios'));
    }

    public function create(): View
    {
        $personas = Persona::all();
        return view('domicilios_entrega.create', compact('personas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'persona_id' => 'required|exists:personas,id',
            'calle' => 'required|string|max:150',
            'numero' => 'required|string|max:10',
            'piso_depto' => 'nullable|string|max:20',
            'localidad' => 'required|string|max:100',
            'indicaciones' => 'nullable|string',
            'es_principal' => 'nullable|boolean',
        ]);

        DomicilioEntrega::create($validated);

        return redirect()->route('domicilios-entrega.index')->with('success', 'Domicilio creado correctamente.');
    }

    public function show(DomicilioEntrega $domicilioEntrega): View
    {
        $domicilioEntrega->load('persona');
        return view('domicilios_entrega.show', compact('domicilioEntrega'));
    }

    public function edit(DomicilioEntrega $domicilioEntrega): View
    {
        $personas = Persona::all();
        return view('domicilios_entrega.edit', compact('domicilioEntrega', 'personas'));
    }

    public function update(Request $request, DomicilioEntrega $domicilioEntrega): RedirectResponse
    {
        $validated = $request->validate([
            'persona_id' => 'required|exists:personas,id',
            'calle' => 'required|string|max:150',
            'numero' => 'required|string|max:10',
            'piso_depto' => 'nullable|string|max:20',
            'localidad' => 'required|string|max:100',
            'indicaciones' => 'nullable|string',
            'es_principal' => 'nullable|boolean',
        ]);

        $domicilioEntrega->update($validated);

        return redirect()->route('domicilios-entrega.index')->with('success', 'Domicilio actualizado correctamente.');
    }

    public function destroy(DomicilioEntrega $domicilioEntrega): RedirectResponse
    {
        $domicilioEntrega->delete();
        return redirect()->route('domicilios-entrega.index')->with('success', 'Domicilio eliminado correctamente.');
    }
}
