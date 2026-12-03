<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoInventario extends Model
{
    protected $table = 'movimientos_inventario';

    protected $fillable = [
        'articulo_id', 'user_id', 'tipo', 'cantidad', 'stock_anterior', 'stock_nuevo', 'motivo', 'referencia',
    ];

    public const TIPOS = [
        'entrada' => 'Entrada (compra)',
        'salida' => 'Salida (merma / pérdida)',
        'ajuste' => 'Ajuste de inventario',
        'venta' => 'Venta',
        'devolucion' => 'Devolución',
        'anulacion' => 'Anulación de factura',
    ];

    public function articulo(): BelongsTo
    {
        return $this->belongsTo(Articulo::class)->withTrashed();
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
