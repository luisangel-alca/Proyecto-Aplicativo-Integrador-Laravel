<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $proveedor = $this->route('proveedor');

        return [
            'tipo_documento_id' => ['required', 'exists:tipos_documento,id'],
            'numero_documento' => [
                'required', 'alpha_num', 'between:8,12',
                Rule::unique('proveedores')
                    ->where('tipo_documento_id', $this->input('tipo_documento_id'))
                    ->ignore($proveedor?->id),
            ],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['nullable', 'string', 'max:100'],
            'nombre_comercial' => ['required', 'string', 'max:120'],
            'direccion' => ['nullable', 'string', 'max:150'],
            'ciudad_id' => ['required', 'exists:ciudades,id'],
            'telefono' => ['nullable', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'email' => ['nullable', 'email', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tipo_documento_id' => 'tipo de documento',
            'numero_documento' => 'número de documento',
            'nombres' => 'razón social o nombres',
            'ciudad_id' => 'ciudad',
        ];
    }
}
