<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('producto')?->id;
        return [
            'nombre' => 'sometimes|required|string|max:150',
            'sku' => 'sometimes|required|string|max:50|unique:productos,sku,' . $id,
            'precio_cop' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'activo' => 'sometimes|boolean',
        ];
    }
}
