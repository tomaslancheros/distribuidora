<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Resources\PedidoResource;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $pedidos = Pedido::with(['cliente', 'detalles.producto'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return PedidoResource::collection($pedidos);
    }

    public function store(StorePedidoRequest $request)
    {
        $datos = $request->validated();

        $pedido = DB::transaction(function () use ($datos, $request) {
            $pedido = Pedido::create([
                'cliente_id' => $datos['cliente_id'],
                'user_id' => $request->user()->id,
                'estado' => 'pendiente',
                'total_cop' => 0,
            ]);

            $totalEnCentavos = 0;

            foreach ($datos['items'] as $item) {
                $producto = Producto::query()
                    ->lockForUpdate()
                    ->findOrFail($item['producto_id']);

                if (! $producto->estado) {
                    abort(422, "El producto {$producto->nombre} no está disponible.");
                }

                if ($producto->stock < $item['cantidad']) {
                    abort(422, "Stock insuficiente para {$producto->nombre}.");
                }

                $producto->decrement('stock', $item['cantidad']);
                $pedido->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $producto->precio,
                ]);

                $precioEnCentavos = (int) round((float) $producto->precio * 100);
                $totalEnCentavos += $precioEnCentavos * $item['cantidad'];
            }

            $pedido->update([
                'total_cop' => number_format($totalEnCentavos / 100, 2, '.', ''),
            ]);

            return $pedido->load(['cliente', 'detalles.producto']);
        });

        return (new PedidoResource($pedido))
            ->response()
            ->setStatusCode(201);
    }

    public function updateStatus(Request $request, Pedido $pedido)
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(['pendiente', 'confirmado', 'despachado', 'cancelado'])],
        ]);

        $pedido = DB::transaction(function () use ($datos, $request, $pedido) {
            $pedido = Pedido::query()
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($pedido->id);

            if ($pedido->estado === $datos['estado']) {
                return $pedido->load(['cliente', 'detalles.producto']);
            }

            $transiciones = [
                'pendiente' => ['confirmado', 'cancelado'],
                'confirmado' => ['despachado', 'cancelado'],
                'despachado' => [],
                'cancelado' => [],
            ];

            abort_unless(
                in_array($datos['estado'], $transiciones[$pedido->estado] ?? [], true),
                422,
                'La transición de estado solicitada no está permitida.'
            );

            if ($datos['estado'] === 'cancelado') {
                foreach ($pedido->detalles as $detalle) {
                    Producto::query()
                        ->lockForUpdate()
                        ->findOrFail($detalle->producto_id)
                        ->increment('stock', $detalle->cantidad);
                }
            }

            $pedido->update(['estado' => $datos['estado']]);

            return $pedido->load(['cliente', 'detalles.producto']);
        });

        return new PedidoResource($pedido);
    }
}
