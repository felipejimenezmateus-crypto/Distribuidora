<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:150',
            'sku' => 'required|string|max:50|unique:productos,sku',
            'precio_cop' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'sometimes|boolean',
        ];
    }
}
