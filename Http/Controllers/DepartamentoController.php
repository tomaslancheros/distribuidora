<?php

namespace App\Http\Controllers;

use App\Services\ApiColombiaService;
use Illuminate\Http\JsonResponse;

class DepartamentoController extends Controller
{
    public function index(ApiColombiaService $apiColombia)
    {
        $departamentos = $apiColombia->departamentos();

        if ($departamentos) {
            $departamentos = collect($departamentos)
                ->sortBy('name')
                ->values()
                ->all();
        }

        return view('departamentos.index', compact('departamentos'));
    }

    public function ciudades(ApiColombiaService $apiColombia, int $departamento): JsonResponse
    {
        $ciudades = $apiColombia->ciudades($departamento);

        if ($ciudades === null) {
            return response()->json([
                'message' => 'No fue posible consultar las ciudades en este momento.',
            ], 503);
        }

        return response()->json(['data' => $ciudades]);
    }
}
