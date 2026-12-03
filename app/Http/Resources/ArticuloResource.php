<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticuloResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo,
            'descripcion' => $this->descripcion,
            'tipo' => $this->whenLoaded('tipoArticulo', fn () => $this->tipoArticulo->descripcion),
            'proveedor' => $this->whenLoaded('proveedor', fn () => $this->proveedor->nombre_comercial),
            'precio_costo' => $this->when($request->user()?->can('articulos.ver-costos'), (float) $this->precio_costo),
            'precio_venta' => (float) $this->precio_venta,
            'precio_con_igv' => $this->precio_con_igv,
            'stock' => $this->stock,
            'stock_minimo' => $this->stock_minimo,
            'stock_bajo' => $this->stock_bajo,
            'fecha_ingreso' => $this->fecha_ingreso?->toDateString(),
        ];
    }
}
