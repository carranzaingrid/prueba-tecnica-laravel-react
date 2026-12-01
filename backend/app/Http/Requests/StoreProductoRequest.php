<?php

namespace App\Http\Requests;

use App\Models\Producto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el permiso lo valida el middleware 'rol' en las rutas
    }

    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', 'max:50', 'unique:productos,sku'],
            'nombre' => ['required', 'string', 'max:150'],
            'precio' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'estado' => ['nullable', Rule::in([Producto::ACTIVO, Producto::INACTIVO])],
        ];
    }
}