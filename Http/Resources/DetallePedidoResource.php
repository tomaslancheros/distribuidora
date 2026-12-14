<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetallePedidoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'producto_id' => $this->producto_id,
            'producto' => $this->producto?->nombre,
            'cantidad' => $this->cantidad,
            'precio_unitario' => (float) $this->precio_unitario,
        ];
    }
}
