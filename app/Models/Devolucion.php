<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Devolucion extends Model
{
    protected $table = 'devoluciones';

    protected $fillable = [
        'detalle_factura_id', 'user_id', 'cantidad', 'motivo', 'monto', 'fecha_devolucion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_devolucion' => 'datetime',
            'monto' => 'decimal:2',
        ];
    }

    public function detalle(): BelongsTo
    {
        return $this->belongsTo(DetalleFactura::class, 'detalle_factura_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
