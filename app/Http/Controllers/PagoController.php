<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\SuscripcionUsuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PagoController extends Controller
{
    public function index(): View
    {
        $pagos = Pago::with('suscripcion.usuario.persona')->paginate(10);
        return view('pagos.index', compact('pagos'));
    }

    public function create(): View
    {
        $suscripciones = SuscripcionUsuario::with('usuario.persona', 'plan')->get();
        return view('pagos.create', compact('suscripciones'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'suscripcion_id' => 'required|exists:suscripciones_usuarios,id',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'nullable|date',
            'metodo_pago' => 'required|string|max:50',
            'estado_pago' => 'nullable|string|max:20',
            'transaccion_externa_id' => 'nullable|string|max:100',
            'comprobante_url' => 'nullable|string|max:255',
        ]);

        Pago::create($validated);

        return redirect()->route('pagos.index')->with('success', 'Pago registrado correctamente.');
    }

    public function show(Pago $pago): View
    {
        $pago->load('suscripcion.usuario.persona', 'suscripcion.plan');
        return view('pagos.show', compact('pago'));
    }

    public function edit(Pago $pago): View
    {
        $suscripciones = SuscripcionUsuario::with('usuario.persona', 'plan')->get();
        return view('pagos.edit', compact('pago', 'suscripciones'));
    }

    public function update(Request $request, Pago $pago): RedirectResponse
    {
        $validated = $request->validate([
            'suscripcion_id' => 'required|exists:suscripciones_usuarios,id',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'nullable|date',
            'metodo_pago' => 'required|string|max:50',
            'estado_pago' => 'nullable|string|max:20',
            'transaccion_externa_id' => 'nullable|string|max:100',
            'comprobante_url' => 'nullable|string|max:255',
        ]);

        $pago->update($validated);

        return redirect()->route('pagos.index')->with('success', 'Pago actualizado correctamente.');
    }

    public function destroy(Pago $pago): RedirectResponse
    {
        $pago->delete();
        return redirect()->route('pagos.index')->with('success', 'Pago eliminado correctamente.');
    }
}
