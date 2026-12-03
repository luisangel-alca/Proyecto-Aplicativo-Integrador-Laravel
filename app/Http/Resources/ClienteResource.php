<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipo_documento' => $this->whenLoaded('tipoDocumento', fn () => $this->tipoDocumento->abreviatura),
            'numero_documento' => $this->numero_documento,
            'nombres' => $this->nombres,
            'apellidos' => $this->apellidos,
            'nombre_completo' => $this->nombre_completo,
            'direccion' => $this->direccion,
            'ciudad' => $this->whenLoaded('ciudad', fn () => $this->ciudad->nombre),
            'telefono' => $this->telefono,
            'email' => $this->email,
        ];
    }
}
