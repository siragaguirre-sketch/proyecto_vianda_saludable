<?php

namespace App\Http\Controllers;

use App\Models\Vianda;
use App\Services\SerpApiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AmazonProductController extends Controller
{
    public function __construct(
        protected SerpApiService $serpApi
    ) {}

    public function index(Request $request): View
    {
        $viandas = Vianda::with('tagsNutricionales')->get();
        $results = null;
        $viandaSeleccionada = null;

        if ($request->has('vianda_id')) {
            $viandaSeleccionada = Vianda::find($request->vianda_id);
            if ($viandaSeleccionada) {
                $results = $this->serpApi->searchAmazon($viandaSeleccionada->nombre);
            }
        }

        return view('amazon-productos.index', compact('viandas', 'results', 'viandaSeleccionada'));
    }
}
