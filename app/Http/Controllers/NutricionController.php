<?php

namespace App\Http\Controllers;

use App\Services\FatSecretService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NutricionController extends Controller
{
    public function __construct(
        protected FatSecretService $fatSecret
    ) {}

    public function index(): View
    {
        $sugerencias = [
            'pollo', 'ensalada', 'arroz', 'pasta', 'salmon',
            'quinoa', 'lentejas', 'huevos', 'avena', 'brocoli',
        ];

        return view('nutricion.index', compact('sugerencias'));
    }

    public function buscar(Request $request): View
    {
        $query = $request->input('q', '');
        $results = [];

        if (strlen($query) >= 2) {
            $results = $this->fatSecret->searchFoods($query);
        }

        $sugerencias = [
            'pollo', 'ensalada', 'arroz', 'pasta', 'salmon',
            'quinoa', 'lentejas', 'huevos', 'avena', 'brocoli',
        ];

        return view('nutricion.index', compact('results', 'query', 'sugerencias'));
    }

    public function buscarJson(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $results = $this->fatSecret->searchFoods($query);

        if (isset($results['error'])) {
            return response()->json($results, 400);
        }

        return response()->json($results);
    }
}
