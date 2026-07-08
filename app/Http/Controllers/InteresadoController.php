<?php

namespace App\Http\Controllers;

use App\Models\Interesado;
use App\Models\Persona;
use App\Models\User;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InteresadoController extends Controller
{
    public function index(): View
    {
        $interesados = Interesado::with('plan')->latest()->paginate(15);
        return view('interesados.index', compact('interesados'));
    }

    public function show(Interesado $interesado): View
    {
        $interesado->load('plan');
        return view('interesados.show', compact('interesado'));
    }

    public function aceptar(Interesado $interesado): RedirectResponse
    {
        $persona = Persona::create([
            'nombre' => $interesado->nombre,
            'apellido' => $interesado->apellido,
            'telefono' => $interesado->telefono,
        ]);

        $password = Str::random(10);

        Usuario::create([
            'persona_id' => $persona->id,
            'email' => $interesado->email,
            'password' => $password,
            'rol' => 'cliente',
        ]);

        User::create([
            'name' => $interesado->nombre_completo,
            'email' => $interesado->email,
            'password' => $password,
        ]);

        $interesado->update(['estado' => 'aceptado']);

        return redirect()->route('interesados.index')
            ->with('success', "Solicitud aceptada. Usuario creado: {$interesado->email} (contraseña: {$password}).");
    }

    public function rechazar(Interesado $interesado): RedirectResponse
    {
        $interesado->update(['estado' => 'rechazado']);
        return redirect()->route('interesados.index')->with('success', 'Solicitud rechazada.');
    }
}
