<?php

namespace App\Http\Requests;

use App\Models\Producto;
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
        return [
            // ignore(): permite conservar su propio SKU al editar
            'sku' => ['required', 'string', 'max:50', Rule::unique('productos', 'sku')->ignore($this->route('producto'))],
            'nombre' => ['required', 'string', 'max:150'],
            'precio' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'estado' => ['required', Rule::in([Producto::ACTIVO, Producto::INACTIVO])],
            // 'stock' no está aquí a propósito: solo cambia con movimientos
        ];
    }
}