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
        $productoId = $this->route('producto')?->id ?? $this->route('producto');

        return [
            'nombre'     => ['required', 'string', 'max:100'],
            'sku'        => ['required', 'string', 'max:40', Rule::unique('productos', 'sku')->ignore($productoId)],
            'precio_cop' => ['required', 'integer', 'min:1'],
            'stock'      => ['required', 'integer', 'min:0'],
            'activo'     => ['sometimes', 'boolean'],
        ];
    }
}