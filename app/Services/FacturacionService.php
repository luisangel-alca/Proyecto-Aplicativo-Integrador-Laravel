<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\DetalleFactura;
use App\Models\Devolucion;
use App\Models\Factura;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Lógica del proceso más importante: facturar, devolver y anular.
 */
class FacturacionService
{
    public function __construct(private InventarioService $inventario) {}

    /**
     * Calcula subtotal, IGV y total a partir de las líneas [articulo_id => cantidad].
     */
    public function calcularTotales(float $subtotal): array
    {
        $igv = round($subtotal * config('facturacion.igv'), 2);

        return [
            'subtotal' => round($subtotal, 2),
            'igv' => $igv,
            'total' => round($subtotal + $igv, 2),
        ];
    }

    /**
     * Registra una factura con sus detalles y descuenta el stock en una sola transacción.
     *
     * @param  array  $datos  cliente_id, forma_pago_id, observacion, items[] (articulo_id, cantidad)
     */
    public function registrar(array $datos, int $userId): Factura
    {
        // Si el mismo artículo se agregó dos veces, se suman las cantidades.
        $lineas = [];
        foreach ($datos['items'] as $item) {
            $id = (int) $item['articulo_id'];
            $lineas[$id] = ($lineas[$id] ?? 0) + (int) $item['cantidad'];
        }

        return DB::transaction(function () use ($datos, $lineas, $userId) {
            $articulos = Articulo::whereIn('id', array_keys($lineas))->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            foreach ($lineas as $id => $cantidad) {
                $articulo = $articulos->get($id);
                if (! $articulo) {
                    throw ValidationException::withMessages(['items' => 'Uno de los artículos ya no está disponible.']);
                }
                if ($cantidad > $articulo->stock) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para {$articulo->descripcion}. Disponible: {$articulo->stock}, solicitado: {$cantidad}.",
                    ]);
                }
                // El precio se toma de la base de datos, nunca del formulario.
                $subtotal += $cantidad * (float) $articulo->precio_venta;
            }

            $factura = Factura::create([
                'numero' => 'TMP-'.uniqid(),
                'cliente_id' => $datos['cliente_id'],
                'user_id' => $userId,
                'forma_pago_id' => $datos['forma_pago_id'],
                'fecha_facturacion' => now(),
                'estado' => Factura::EMITIDA,
                'observacion' => $datos['observacion'] ?? null,
            ] + $this->calcularTotales($subtotal));

            $factura->update([
                'numero' => config('facturacion.serie').'-'.str_pad((string) $factura->id, 8, '0', STR_PAD_LEFT),
            ]);

            foreach ($lineas as $id => $cantidad) {
                $articulo = $articulos->get($id);
                $factura->detalles()->create([
                    'articulo_id' => $id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $articulo->precio_venta,
                    'subtotal' => round($cantidad * (float) $articulo->precio_venta, 2),
                ]);
                $this->inventario->mover($articulo, -$cantidad, 'venta', $userId, 'Venta', $factura->numero);
            }

            return $factura->load('detalles.articulo');
        });
    }

    /**
     * Registra la devolución de parte de una línea de factura y repone el stock.
     */
    public function devolver(DetalleFactura $detalle, int $cantidad, string $motivo, int $userId): Devolucion
    {
        return DB::transaction(function () use ($detalle, $cantidad, $motivo, $userId) {
            $detalle = DetalleFactura::with('factura', 'articulo')->lockForUpdate()->findOrFail($detalle->id);

            if ($detalle->factura->anulada) {
                throw ValidationException::withMessages(['cantidad' => 'No se puede devolver sobre una factura anulada.']);
            }
            if ($cantidad > $detalle->cantidad_disponible) {
                throw ValidationException::withMessages([
                    'cantidad' => "Solo se pueden devolver {$detalle->cantidad_disponible} unidades de este artículo.",
                ]);
            }

            $monto = round($cantidad * (float) $detalle->precio_unitario * (1 + config('facturacion.igv')), 2);

            $devolucion = $detalle->devoluciones()->create([
                'user_id' => $userId,
                'cantidad' => $cantidad,
                'motivo' => $motivo,
                'monto' => $monto,
                'fecha_devolucion' => now(),
            ]);

            $detalle->increment('cantidad_devuelta', $cantidad);
            $this->inventario->mover($detalle->articulo, $cantidad, 'devolucion', $userId, $motivo, $detalle->factura->numero);

            return $devolucion;
        });
    }

    /**
     * Anula una factura y devuelve al stock lo que no se había devuelto.
     */
    public function anular(Factura $factura, int $userId, string $motivo): Factura
    {
        return DB::transaction(function () use ($factura, $userId, $motivo) {
            $factura = Factura::with('detalles.articulo')->lockForUpdate()->findOrFail($factura->id);

            if ($factura->anulada) {
                throw ValidationException::withMessages(['motivo' => 'La factura ya se encuentra anulada.']);
            }

            foreach ($factura->detalles as $detalle) {
                if ($detalle->cantidad_disponible > 0) {
                    $this->inventario->mover($detalle->articulo, $detalle->cantidad_disponible, 'anulacion', $userId, $motivo, $factura->numero);
                }
            }

            $factura->update([
                'estado' => Factura::ANULADA,
                'observacion' => trim(($factura->observacion ? $factura->observacion.' | ' : '').'ANULADA: '.$motivo),
            ]);

            return $factura;
        });
    }
}
