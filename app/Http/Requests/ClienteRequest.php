<?php

namespace App\Http\Requests;

use App\Models\TipoDocumento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validaciones para registrar y actualizar clientes (web y API).
 */
class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // la autorización la hace el middleware de permisos
    }

    public function rules(): array
    {
        $cliente = $this->route('cliente');

        return [
            'tipo_documento_id' => ['required', 'exists:tipos_documento,id'],
            'numero_documento' => [
                'required', 'alpha_num', 'between:8,12',
                Rule::unique('clientes')
                    ->where('tipo_documento_id', $this->input('tipo_documento_id'))
                    ->ignore($cliente?->id),
            ],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['nullable', 'string', 'max:100'],
            'direccion' => ['nullable', 'string', 'max:150'],
            'ciudad_id' => ['required', 'exists:ciudades,id'],
            'telefono' => ['nullable', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'email' => ['nullable', 'email', 'max:100'],
        ];
    }

    /** Valida que el número tenga la longitud del tipo de documento (DNI 8, RUC 11). */
    public function after(): array
    {
        return [function (Validator $validator) {
            $tipo = TipoDocumento::find($this->input('tipo_documento_id'));
            $numero = (string) $this->input('numero_documento');
            if ($tipo && $tipo->longitud && in_array($tipo->abreviatura, ['DNI', 'RUC']) && (strlen($numero) !== $tipo->longitud || ! ctype_digit($numero))) {
                $validator->errors()->add('numero_documento', "El {$tipo->abreviatura} debe tener {$tipo->longitud} dígitos.");
            }
        }];
    }

    public function attributes(): array
    {
        return [
            'tipo_documento_id' => 'tipo de documento',
            'numero_documento' => 'número de documento',
            'ciudad_id' => 'ciudad',
        ];
    }
}
