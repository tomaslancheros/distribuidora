@extends('layouts.app')

@section('titulo', 'Catálogo - Distribuidora Tomás Lancheros')

@section('contenido')

<div class="encabezado-seccion">
    <h1>Catálogo de repuestos</h1>
    <p>Repuestos y accesorios para motocicletas Bajaj Pulsar NS 200 FI</p>
</div>

<div style="margin-top: 16px; padding: 12px 16px; border-radius: 10px; background: var(--azul-oscuro); color: #fff; font-weight: 600;">
    @if ($tasaTrm)
        TRM del día: ${{ number_format($tasaTrm, 2, ',', '.') }} COP por USD
    @else
        No pudimos consultar la TRM en este momento. Los precios en USD no se muestran.
    @endif
</div>

<form method="GET" action="{{ route('inicio') }}" class="barra-filtros">
    <input type="text" name="buscar" placeholder="Buscar por nombre o referencia..."
           value="{{ request('buscar') }}">

    <select name="categoria">
        <option value="">Todas las categorías</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" @selected(request('categoria') == $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn">Filtrar</button>
</form>

@if ($productos->isEmpty())
    <div class="sin-resultados">
        <h3>No encontramos productos con esos criterios.</h3>
        <p>Intenta con otra palabra o cambia la categoría.</p>
    </div>
@else
    <div class="grid-productos">
        @foreach ($productos as $producto)
            <article class="tarjeta">
                <div class="tarjeta-cuerpo">
                    <span class="categoria">{{ $producto->categoria->nombre }}</span>
                    <h3>{{ $producto->nombre }}</h3>
                    <span class="referencia">Ref: {{ $producto->referencia }}</span>
                    @if ($producto->marca)
                        <span class="referencia">Marca: {{ $producto->marca }}</span>
                    @endif

                    @if ($producto->stock == 0)
                        <span class="stock stock-agotado">Agotado</span>
                    @elseif ($producto->stock <= 5)
                        <span class="stock stock-bajo">Últimas {{ $producto->stock }} unidades</span>
                    @else
                        <span class="stock stock-ok">Disponibles: {{ $producto->stock }}</span>
                    @endif

                    <div class="precio">${{ number_format($producto->precio, 0, ',', '.') }} COP</div>

                    @if ($tasaTrm)
                        <span class="referencia">
                            ≈ US$ {{ number_format($producto->precio / $tasaTrm, 2, ',', '.') }}
                        </span>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif

@endsection
