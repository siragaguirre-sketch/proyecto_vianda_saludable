<?php

namespace App\Http\Controllers;

use App\Models\PlanSuscripcion;
use App\Models\SuscripcionUsuario;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuscripcionUsuarioController extends Controller
{
    public function index(): View
    {
        $suscripciones = SuscripcionUsuario::with('usuario.persona', 'plan')->paginate(10);
        return view('suscripciones_usuarios.index', compact('suscripciones'));
    }

    public function create(): View
    {
        $usuarios = Usuario::with('persona')->get();
        $planes = PlanSuscripcion::all();
        return view('suscripciones_usuarios.create', compact('usuarios', 'planes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'plan_id' => 'required|exists:planes_suscripcion,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'estado' => 'nullable|string|max:20',
        ]);

        SuscripcionUsuario::create($validated);

        return redirect()->route('suscripciones-usuarios.index')->with('success', 'Suscripción creada correctamente.');
    }

    public function show(SuscripcionUsuario $suscripcionesUsuario): View
    {
        $suscripcionesUsuario->load('usuario.persona', 'plan', 'pagos', 'entregasDiarias');
        return view('suscripciones_usuarios.show', compact('suscripcionesUsuario'));
    }

    public function edit(SuscripcionUsuario $suscripcionesUsuario): View
    {
        $usuarios = Usuario::with('persona')->get();
        $planes = PlanSuscripcion::all();
        return view('suscripciones_usuarios.edit', compact('suscripcionesUsuario', 'usuarios', 'planes'));
    }

    public function update(Request $request, SuscripcionUsuario $suscripcionesUsuario): RedirectResponse
    {
        $validated = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'plan_id' => 'required|exists:planes_suscripcion,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'estado' => 'nullable|string|max:20',
        ]);

        $suscripcionesUsuario->update($validated);

        return redirect()->route('suscripciones-usuarios.index')->with('success', 'Suscripción actualizada correctamente.');
    }

    public function destroy(SuscripcionUsuario $suscripcionesUsuario): RedirectResponse
    {
        $suscripcionesUsuario->delete();
        return redirect()->route('suscripciones-usuarios.index')->with('success', 'Suscripción eliminada correctamente.');
    }
}
