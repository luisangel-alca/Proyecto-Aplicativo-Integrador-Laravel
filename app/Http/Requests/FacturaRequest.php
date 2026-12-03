<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', Rule::exists('clientes', 'id')->whereNull('deleted_at')],
            'forma_pago_id' => ['required', 'exists:formas_pago,id'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.articulo_id' => ['required', Rule::exists('articulos', 'id')->whereNull('deleted_at')],
            'items.*.cantidad' => ['required', 'integer', 'min:1', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Agregue al menos un artículo a la factura.',
            'items.min' => 'Agregue al menos un artículo a la factura.',
        ];
    }

    public function attributes(): array
    {
        return [
            'cliente_id' => 'cliente',
            'forma_pago_id' => 'forma de pago',
            'items.*.articulo_id' => 'artículo',
            'items.*.cantidad' => 'cantidad',
        ];
    }
}
