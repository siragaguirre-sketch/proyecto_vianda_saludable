<?php

namespace App\Http\Controllers;

use App\Models\IngredienteVianda;
use App\Models\TagNutricional;
use App\Models\Vianda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ViandaController extends Controller
{
    public function index(): View
    {
        $viandas = Vianda::with('tagsNutricionales', 'ingredientes')->paginate(10);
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
            'ingredientes' => 'nullable|array',
            'ingredientes.*.food_id' => 'required|string|max:50',
            'ingredientes.*.food_name' => 'required|string|max:200',
            'ingredientes.*.calorias' => 'nullable|numeric',
            'ingredientes.*.proteinas' => 'nullable|numeric',
            'ingredientes.*.grasas' => 'nullable|numeric',
            'ingredientes.*.carbohidratos' => 'nullable|numeric',
            'ingredientes.*.cantidad' => 'nullable|numeric|min:0',
            'ingredientes.*.unidad' => 'nullable|string|max:50',
        ]);

        $vianda = Vianda::create($validated);

        if ($request->has('tags')) {
            $vianda->tagsNutricionales()->sync($request->tags);
        }

        if ($request->has('ingredientes')) {
            foreach ($request->ingredientes as $ing) {
                $vianda->ingredientes()->create($ing);
            }
        }

        return redirect()->route('viandas.index')->with('success', 'Vianda creada correctamente.');
    }

    public function show(Vianda $vianda): View
    {
        $vianda->load('tagsNutricionales', 'menus', 'ingredientes');
        return view('viandas.show', compact('vianda'));
    }

    public function edit(Vianda $vianda): View
    {
        $tags = TagNutricional::all();
        $vianda->load('tagsNutricionales', 'ingredientes');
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
            'ingredientes' => 'nullable|array',
            'ingredientes.*.food_id' => 'required|string|max:50',
            'ingredientes.*.food_name' => 'required|string|max:200',
            'ingredientes.*.calorias' => 'nullable|numeric',
            'ingredientes.*.proteinas' => 'nullable|numeric',
            'ingredientes.*.grasas' => 'nullable|numeric',
            'ingredientes.*.carbohidratos' => 'nullable|numeric',
            'ingredientes.*.cantidad' => 'nullable|numeric|min:0',
            'ingredientes.*.unidad' => 'nullable|string|max:50',
        ]);

        $vianda->update($validated);

        if ($request->has('tags')) {
            $vianda->tagsNutricionales()->sync($request->tags);
        }

        if ($request->has('ingredientes')) {
            $vianda->ingredientes()->delete();
            foreach ($request->ingredientes as $ing) {
                $vianda->ingredientes()->create($ing);
            }
        }

        return redirect()->route('viandas.index')->with('success', 'Vianda actualizada correctamente.');
    }

    public function destroy(Vianda $vianda): RedirectResponse
    {
        $vianda->delete();
        return redirect()->route('viandas.index')->with('success', 'Vianda eliminada correctamente.');
    }
}
