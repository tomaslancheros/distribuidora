<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productoId = $this->route('producto')?->id;

        return [
            'categoria_id' => ['sometimes', 'required', 'integer', 'exists:categorias,id'],
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'referencia' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('productos', 'referencia')->ignore($productoId),
            ],
            'descripcion' => ['sometimes', 'nullable', 'string'],
            'marca' => ['sometimes', 'nullable', 'string', 'max:100'],
            'modelo_compatible' => ['sometimes', 'nullable', 'string', 'max:100'],
            'precio' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'estado' => ['sometimes', 'boolean'],
        ];
    }
}
