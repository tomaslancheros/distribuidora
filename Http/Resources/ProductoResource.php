<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'referencia' => $this->referencia,
            'descripcion' => $this->descripcion,
            'marca' => $this->marca,
            'modelo_compatible' => $this->modelo_compatible,
            'precio' => (float) $this->precio,
            'stock' => $this->stock,
            'estado' => (bool) $this->estado,
            'categoria' => $this->categoria?->nombre,
        ];
    }
}
