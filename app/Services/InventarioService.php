<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\MovimientoInventario;
use Illuminate\Validation\ValidationException;

/**
 * Centraliza todo cambio de stock y deja registro en el kardex.
 * Debe llamarse dentro de una transacción (DB::transaction).
 */
class InventarioService
{
    /**
     * @param  int  $cantidad  positivo suma stock, negativo resta stock
     */
    public function mover(Articulo $articulo, int $cantidad, string $tipo, int $userId, ?string $motivo = null, ?string $referencia = null): MovimientoInventario
    {
        // Se vuelve a leer el artículo bloqueando la fila para evitar ventas simultáneas.
        $articulo = Articulo::withTrashed()->lockForUpdate()->findOrFail($articulo->id);

        $anterior = $articulo->stock;
        $nuevo = $anterior + $cantidad;

        if ($nuevo < 0) {
            throw ValidationException::withMessages([
                'stock' => "Stock insuficiente para {$articulo->descripcion}. Disponible: {$anterior}.",
            ]);
        }

        $articulo->update(['stock' => $nuevo]);

        return MovimientoInventario::create([
            'articulo_id' => $articulo->id,
            'user_id' => $userId,
            'tipo' => $tipo,
            'cantidad' => $cantidad,
            'stock_anterior' => $anterior,
            'stock_nuevo' => $nuevo,
            'motivo' => $motivo,
            'referencia' => $referencia,
        ]);
    }
}
