<?php

namespace App\Http\Controllers;

use App\Models\TagNutricional;
use App\Models\Vianda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ViandaController extends Controller
{
    public function index(): View
    {
        $viandas = Vianda::with('tagsNutricionales')->paginate(10);
        return view('viandas.index', compact('viandas'));
    }

    public function create(): View
    {
        $tags = TagNutricional::all();
        return view('viandas.create', compact('tags'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'calorias' => 'nullable|integer|min:0',
            'stock_disponible' => 'nullable|integer|min:0',
            'precio_unitario' => 'required|numeric|min:0',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags_nutricionales,id',
        ]);

        $vianda = Vianda::create($validated);

        if ($request->has('tags')) {
            $vianda->tagsNutricionales()->sync($request->tags);
        }

        return redirect()->route('viandas.index')->with('success', 'Vianda creada correctamente.');
    }

    public function show(Vianda $vianda): View
    {
        $vianda->load('tagsNutricionales', 'menus');
        return view('viandas.show', compact('vianda'));
    }

    public function edit(Vianda $vianda): View
    {
        $tags = TagNutricional::all();
        $vianda->load('tagsNutricionales');
        return view('viandas.edit', compact('vianda', 'tags'));
    }

    public function update(Request $request, Vianda $vianda): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'calorias' => 'nullable|integer|min:0',
            'stock_disponible' => 'nullable|integer|min:0',
            'precio_unitario' => 'required|numeric|min:0',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags_nutricionales,id',
        ]);

        $vianda->update($validated);

        if ($request->has('tags')) {
            $vianda->tagsNutricionales()->sync($request->tags);
        }

        return redirect()->route('viandas.index')->with('success', 'Vianda actualizada correctamente.');
    }

    public function destroy(Vianda $vianda): RedirectResponse
    {
        $vianda->delete();
        return redirect()->route('viandas.index')->with('success', 'Vianda eliminada correctamente.');
    }
}
