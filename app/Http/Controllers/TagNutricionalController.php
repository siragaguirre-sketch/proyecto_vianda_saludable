<?php

namespace App\Http\Controllers;

use App\Models\TagNutricional;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagNutricionalController extends Controller
{
    public function index(): View
    {
        $tags = TagNutricional::withCount('viandas')->paginate(10);
        return view('tags_nutricionales.index', compact('tags'));
    }

    public function create(): View
    {
        return view('tags_nutricionales.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:tags_nutricionales,nombre',
            'descripcion' => 'nullable|string',
        ]);

        TagNutricional::create($validated);

        return redirect()->route('tags-nutricionales.index')->with('success', 'Tag nutricional creado correctamente.');
    }

    public function show(TagNutricional $tagNutricional): View
    {
        $tagNutricional->load('viandas');
        return view('tags_nutricionales.show', compact('tagNutricional'));
    }

    public function edit(TagNutricional $tagNutricional): View
    {
        return view('tags_nutricionales.edit', compact('tagNutricional'));
    }

    public function update(Request $request, TagNutricional $tagNutricional): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:50|unique:tags_nutricionales,nombre,' . $tagNutricional->id,
            'descripcion' => 'nullable|string',
        ]);

        $tagNutricional->update($validated);

        return redirect()->route('tags-nutricionales.index')->with('success', 'Tag nutricional actualizado correctamente.');
    }

    public function destroy(TagNutricional $tagNutricional): RedirectResponse
    {
        $tagNutricional->delete();
        return redirect()->route('tags-nutricionales.index')->with('success', 'Tag nutricional eliminado correctamente.');
    }
}
