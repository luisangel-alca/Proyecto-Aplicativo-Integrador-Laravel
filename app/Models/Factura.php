<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Factura extends Model
{
    public const EMITIDA = 'emitida';
    public const ANULADA = 'anulada';

    protected $table = 'facturas';

    protected $fillable = [
        'numero', 'cliente_id', 'user_id', 'forma_pago_id', 'fecha_facturacion',
        'subtotal', 'igv', 'total', 'estado', 'observacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_facturacion' => 'datetime',
            'subtotal' => 'decimal:2',
            'igv' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class)->withTrashed();
    }

    /** Empleado que registró la factura (reemplaza "Nombre_empleado"). */
    public function empleado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function formaPago(): BelongsTo
    {
        return $this->belongsTo(FormaPago::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleFactura::class);
    }

    public function articulos(): BelongsToMany
    {
        return $this->belongsToMany(Articulo::class, 'detalle_facturas')
            ->withPivot(['cantidad', 'precio_unitario', 'subtotal', 'cantidad_devuelta'])
            ->withTimestamps();
    }

    public function devoluciones(): HasManyThrough
    {
        return $this->hasManyThrough(Devolucion::class, DetalleFactura::class);
    }

    public function getAnuladaAttribute(): bool
    {
        return $this->estado === self::ANULADA;
    }

    public function scopeEmitidas(Builder $query): Builder
    {
        return $query->where('estado', self::EMITIDA);
    }

    public function scopeEntreFechas(Builder $query, ?string $desde, ?string $hasta): Builder
    {
        return $query
            ->when($desde, fn ($q) => $q->where('fecha_facturacion', '>=', $desde.' 00:00:00'))
            ->when($hasta, fn ($q) => $q->where('fecha_facturacion', '<=', $hasta.' 23:59:59'));
    }
}
