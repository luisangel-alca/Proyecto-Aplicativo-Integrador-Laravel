<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MovimientoInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'articulo_id' => ['required', Rule::exists('articulos', 'id')->whereNull('deleted_at')],
            'tipo' => ['required', Rule::in(['entrada', 'salida', 'ajuste'])],
            // En "ajuste" la cantidad es el stock real contado (puede ser 0).
            'cantidad' => ['required', 'integer', $this->input('tipo') === 'ajuste' ? 'min:0' : 'min:1', 'max:100000'],
            'motivo' => ['required', 'string', 'min:3', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return ['articulo_id' => 'artículo', 'tipo' => 'tipo de movimiento'];
    }
}
