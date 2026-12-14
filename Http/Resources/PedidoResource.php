<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'estado' => $this->estado,
            'total_cop' => (float) $this->total_cop,
            'created_at' => $this->created_at?->toISOString(),
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'detalles' => DetallePedidoResource::collection($this->whenLoaded('detalles')),
        ];
    }
}
