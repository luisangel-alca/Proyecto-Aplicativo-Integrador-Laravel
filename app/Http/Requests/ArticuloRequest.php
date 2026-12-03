<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticuloRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $articulo = $this->route('articulo');
        $creando = $articulo === null;

        return [
            'codigo' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('articulos')->ignore($articulo?->id)],
            'descripcion' => ['required', 'string', 'max:150'],
            'tipo_articulo_id' => ['required', 'exists:tipos_articulo,id'],
            'proveedor_id' => ['required', Rule::exists('proveedores', 'id')->whereNull('deleted_at')],
            'precio_costo' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'precio_venta' => ['required', 'numeric', 'gt:0', 'gte:precio_costo', 'max:99999999'],
            // El stock solo se indica al crear; después se modifica desde Inventario (kardex).
            'stock' => [$creando ? 'required' : 'prohibited', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'fecha_ingreso' => ['required', 'date', 'before_or_equal:today'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'precio_venta.gte' => 'El precio de venta no puede ser menor que el precio de costo.',
            'stock.prohibited' => 'El stock se actualiza desde el módulo de Inventario.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tipo_articulo_id' => 'tipo de artículo',
            'proveedor_id' => 'proveedor',
            'precio_costo' => 'precio de costo',
            'precio_venta' => 'precio de venta',
            'stock_minimo' => 'stock mínimo',
            'fecha_ingreso' => 'fecha de ingreso',
        ];
    }
}
