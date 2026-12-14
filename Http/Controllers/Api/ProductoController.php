<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => ['sometimes', 'string', 'max:100'],
            'precio_max' => ['sometimes', 'numeric', 'min:0'],
        ]);

        $productos = Producto::with('categoria')
            ->where('estado', true)
            ->when(isset($filtros['buscar']), function ($query) use ($filtros) {
                $texto = $filtros['buscar'];
                $query->where(function ($q) use ($texto) {
                    $q->where('nombre', 'like', "%{$texto}%")
                        ->orWhere('referencia', 'like', "%{$texto}%");
                });
            })
            ->when(isset($filtros['precio_max']), function ($query) use ($filtros) {
                $query->where('precio', '<=', $filtros['precio_max']);
            })
            ->orderBy('nombre')
            ->paginate(10);

        return ProductoResource::collection($productos);
    }

    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());

        return (new ProductoResource($producto->load('categoria')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Producto $producto)
    {
        return new ProductoResource($producto->load('categoria'));
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());

        return new ProductoResource($producto->load('categoria'));
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detalles()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el producto porque hace parte del historial de pedidos.',
            ], 409);
        }

        $producto->delete();

        return response()->noContent();
    }
}
