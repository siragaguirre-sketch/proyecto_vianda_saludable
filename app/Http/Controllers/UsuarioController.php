<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $usuarios = Usuario::with('persona')->paginate(10);
        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        $personas = Persona::all();
        return view('usuarios.create', compact('personas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'persona_id' => 'required|exists:personas,id',
            'email' => 'required|email|max:150|unique:usuarios,email',
            'password' => 'required|string|min:8',
            'rol' => 'nullable|string|max:50',
        ]);

        Usuario::create($validated);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function show(Usuario $usuario): View
    {
        $usuario->load('persona', 'suscripciones.plan');
        return view('usuarios.show', compact('usuario'));
    }

    public function edit(Usuario $usuario): View
    {
        $personas = Persona::all();
        return view('usuarios.edit', compact('usuario', 'personas'));
    }

    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $validated = $request->validate([
            'persona_id' => 'required|exists:personas,id',
            'email' => 'required|email|max:150|unique:usuarios,email,' . $usuario->id,
            'password' => 'nullable|string|min:8',
            'rol' => 'nullable|string|max:50',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $usuario->update($validated);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Usuario $usuario): RedirectResponse
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
