<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetalleFactura extends Model
{
    protected $table = 'detalle_facturas';

    protected $fillable = [
        'factura_id', 'articulo_id', 'cantidad', 'precio_unitario', 'subtotal', 'cantidad_devuelta',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'cantidad_devuelta' => 'integer',
            'precio_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class);
    }

    public function articulo(): BelongsTo
    {
        return $this->belongsTo(Articulo::class)->withTrashed();
    }

    public function devoluciones(): HasMany
    {
        return $this->hasMany(Devolucion::class);
    }

    public function getCantidadDisponibleAttribute(): int
    {
        return $this->cantidad - $this->cantidad_devuelta;
    }
}
