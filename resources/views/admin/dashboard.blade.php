@extends('layouts.app')

@section('titulo', 'Panel administrativo - Distribuidora Tomás Lancheros')

@section('contenido')

<div class="encabezado-seccion">
    <h1>Panel administrativo</h1>
    <p>Resumen general del inventario</p>
</div>

<div class="grid-productos" style="margin-top: 20px;">
    <article class="tarjeta">
        <div class="tarjeta-cuerpo">
            <span class="categoria">Productos</span>
            <div class="precio">{{ $totalProductos }}</div>
            <span class="referencia">Activos: {{ $productosActivos }} · Inactivos: {{ $productosInactivos }}</span>
        </div>
    </article>

    <article class="tarjeta">
        <div class="tarjeta-cuerpo">
            <span class="categoria">Categorías</span>
            <div class="precio">{{ $totalCategorias }}</div>
        </div>
    </article>

    <article class="tarjeta">
        <div class="tarjeta-cuerpo">
            <span class="categoria">Agotados</span>
            <div class="precio stock-agotado">{{ $agotados }}</div>
        </div>
    </article>

    <article class="tarjeta">
        <div class="tarjeta-cuerpo">
            <span class="categoria">Stock bajo (5 o menos)</span>
            <div class="precio stock-bajo">{{ $stockBajo }}</div>
        </div>
    </article>

    <article class="tarjeta">
        <div class="tarjeta-cuerpo">
            <span class="categoria">Valor del inventario</span>
            <div class="precio">${{ number_format((float) $valorInventario, 0, ',', '.') }} COP</div>
        </div>
    </article>
</div>

<h2 class="titulo-tabla">Productos con stock bajo o agotado</h2>

@if ($productosCriticos->isEmpty())
    <div class="sin-resultados">
        <p>Todos los productos tienen existencias suficientes.</p>
    </div>
@else
    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Referencia</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Stock</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productosCriticos as $producto)
                    <tr>
                        <td>{{ $producto->referencia }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria->nombre }}</td>
                        <td class="{{ $producto->stock == 0 ? 'stock-agotado' : 'stock-bajo' }}">{{ $producto->stock }}</td>
                        <td>${{ number_format($producto->precio, 0, ',', '.') }} COP</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
