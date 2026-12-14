<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productoId = $this->route('producto')?->id;

        return [
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:100',
            'referencia' => [
                'required',
                'string',
                'max:50',
                Rule::unique('productos', 'referencia')->ignore($productoId),
            ],
            'descripcion' => 'nullable|string',
            'marca' => 'nullable|string|max:100',
            'modelo_compatible' => 'nullable|string|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'estado' => 'boolean',
        ];
    }
}
