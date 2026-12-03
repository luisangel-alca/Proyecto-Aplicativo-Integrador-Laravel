<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DevolucionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'detalle_factura_id' => ['required', 'exists:detalle_facturas,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'motivo' => ['required', 'string', 'min:5', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return ['detalle_factura_id' => 'artículo de la factura'];
    }
}
