<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonaController extends Controller
{
    public function index(): View
    {
        $personas = Persona::with('usuario')->paginate(10);
        return view('personas.index', compact('personas'));
    }

    public function create(): View
    {
        return view('personas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'dni' => 'nullable|string|max:20|unique:personas,dni',
            'telefono' => 'nullable|string|max:30',
        ]);

        Persona::create($validated);

        return redirect()->route('personas.index')->with('success', 'Persona creada correctamente.');
    }

    public function show(Persona $persona): View
    {
        $persona->load('usuario', 'domiciliosEntrega', 'preferenciasUsuario.tagNutricional');
        return view('personas.show', compact('persona'));
    }

    public function edit(Persona $persona): View
    {
        return view('personas.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'dni' => 'nullable|string|max:20|unique:personas,dni,' . $persona->id,
            'telefono' => 'nullable|string|max:30',
        ]);

        $persona->update($validated);

        return redirect()->route('personas.index')->with('success', 'Persona actualizada correctamente.');
    }

    public function destroy(Persona $persona): RedirectResponse
    {
        $persona->delete();
        return redirect()->route('personas.index')->with('success', 'Persona eliminada correctamente.');
    }
}
