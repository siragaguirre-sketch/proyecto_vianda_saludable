<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Vianda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::withCount('viandas')->paginate(10);
        return view('menus.index', compact('menus'));
    }

    public function create(): View
    {
        $viandas = Vianda::all();
        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
        return view('menus.create', compact('viandas', 'dias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        if ($request->hasFile('imagen')) {
            $validated['imagen'] = $request->file('imagen')->store('menus', 'public');
        }

        $menu = Menu::create($validated);

        if ($request->has('viandas')) {
            $menu->viandas()->sync($request->viandas);
        }

        return redirect()->route('menus.index')->with('success', 'Menú creado correctamente.');
    }

    public function show(Menu $menu): View
    {
        $menu->load('viandas', 'menuViandas.vianda');
        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu): View
    {
        $viandas = Vianda::all();
        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
        $menu->load('viandas');
        return view('menus.edit', compact('menu', 'viandas', 'dias'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        if ($request->hasFile('imagen')) {
            if ($menu->imagen) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($menu->imagen);
            }
            $validated['imagen'] = $request->file('imagen')->store('menus', 'public');
        }

        $menu->update($validated);

        if ($request->has('viandas')) {
            $menu->viandas()->sync($request->viandas);
        }

        return redirect()->route('menus.index')->with('success', 'Menú actualizado correctamente.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->imagen) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($menu->imagen);
        }
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menú eliminado correctamente.');
    }
}
