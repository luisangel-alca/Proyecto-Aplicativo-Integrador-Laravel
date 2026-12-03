<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FacturaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'fecha' => $this->fecha_facturacion->toDateTimeString(),
            'estado' => $this->estado,
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'vendedor' => $this->whenLoaded('empleado', fn () => $this->empleado->name),
            'forma_pago' => $this->whenLoaded('formaPago', fn () => $this->formaPago->descripcion),
            'subtotal' => (float) $this->subtotal,
            'igv' => (float) $this->igv,
            'total' => (float) $this->total,
            'detalles' => $this->whenLoaded('detalles', fn () => $this->detalles->map(fn ($d) => [
                'articulo' => $d->articulo->descripcion,
                'cantidad' => $d->cantidad,
                'cantidad_devuelta' => $d->cantidad_devuelta,
                'precio_unitario' => (float) $d->precio_unitario,
                'subtotal' => (float) $d->subtotal,
            ])),
        ];
    }
}
