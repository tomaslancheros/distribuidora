<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();
        $productosActivos = Producto::where('estado', true)->count();
        $productosInactivos = Producto::where('estado', false)->count();
        $totalCategorias = Categoria::count();

        $agotados = Producto::where('stock', 0)->count();
        $stockBajo = Producto::where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->count();

        $valorInventario = Producto::selectRaw('COALESCE(SUM(precio * stock), 0) as total')
            ->value('total');

        $productosCriticos = Producto::with('categoria')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalProductos',
            'productosActivos',
            'productosInactivos',
            'totalCategorias',
            'agotados',
            'stockBajo',
            'valorInventario',
            'productosCriticos'
        ));
    }
}
