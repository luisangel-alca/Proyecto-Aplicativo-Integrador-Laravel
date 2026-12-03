<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Articulo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'articulos';

    protected $fillable = [
        'codigo', 'descripcion', 'tipo_articulo_id', 'proveedor_id', 'precio_costo',
        'precio_venta', 'stock', 'stock_minimo', 'fecha_ingreso', 'imagen',
    ];

    protected function casts(): array
    {
        return [
            'precio_costo' => 'decimal:2',
            'precio_venta' => 'decimal:2',
            'stock' => 'integer',
            'stock_minimo' => 'integer',
            'fecha_ingreso' => 'date',
        ];
    }

    public function tipoArticulo(): BelongsTo
    {
        return $this->belongsTo(TipoArticulo::class);
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleFactura::class);
    }

    /** Relación muchos a muchos con facturas a través de detalle_facturas. */
    public function facturas(): BelongsToMany
    {
        return $this->belongsToMany(Factura::class, 'detalle_facturas')
            ->withPivot(['cantidad', 'precio_unitario', 'subtotal', 'cantidad_devuelta'])
            ->withTimestamps();
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class);
    }

    public function getStockBajoAttribute(): bool
    {
        return $this->stock <= $this->stock_minimo;
    }

    public function getPrecioConIgvAttribute(): float
    {
        return round($this->precio_venta * (1 + config('facturacion.igv')), 2);
    }

    public function scopeBuscar(Builder $query, ?string $texto): Builder
    {
        if (! $texto) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($texto) {
            $q->where('codigo', 'like', "%{$texto}%")
                ->orWhere('descripcion', 'like', "%{$texto}%");
        });
    }

    public function scopeStockBajo(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'stock_minimo');
    }
}
