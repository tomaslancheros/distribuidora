<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Services\TrmService;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function catalogo(Request $request, TrmService $trm)
    {
        $categorias = Categoria::where('estado', true)
            ->orderBy('nombre')
            ->get();

        $productos = Producto::with('categoria')
            ->where('estado', true)
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $texto = $request->buscar;
                $query->where(function ($q) use ($texto) {
                    $q->where('nombre', 'like', "%{$texto}%")
                      ->orWhere('referencia', 'like', "%{$texto}%");
                });
            })
            ->when($request->filled('categoria'), function ($query) use ($request) {
                $query->where('categoria_id', $request->categoria);
            })
            ->orderBy('nombre')
            ->get();

        return view('catalogo', [
            'categorias' => $categorias,
            'productos' => $productos,
            'tasaTrm' => $trm->tasaActual(),
        ]);
    }
}
