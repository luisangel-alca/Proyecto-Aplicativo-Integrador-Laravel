<?php

namespace Tests\Feature;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\FormaPago;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacturacionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrar();
    }

    private function facturar(array $items, $user = null)
    {
        return $this->actingAs($user ?? $this->usuario('Vendedor'))->post(route('facturas.store'), [
            'cliente_id' => Cliente::first()->id,
            'forma_pago_id' => FormaPago::first()->id,
            'items' => $items,
        ]);
    }

    public function test_factura_calcula_totales_igv_y_descuenta_stock(): void
    {
        $a = Articulo::where('codigo', 'ABA-001')->first(); // 22.90
        $b = Articulo::where('codigo', 'BEB-001')->first(); // 6.50
        [$stockA, $stockB] = [$a->stock, $b->stock];

        $this->facturar([
            ['articulo_id' => $a->id, 'cantidad' => 2],
            ['articulo_id' => $b->id, 'cantidad' => 3],
        ])->assertRedirect();

        $factura = Factura::latest('id')->first();
        $this->assertEquals(65.30, (float) $factura->subtotal);   // 2*22.90 + 3*6.50
        $this->assertEquals(11.75, (float) $factura->igv);        // 18 %
        $this->assertEquals(77.05, (float) $factura->total);
        $this->assertMatchesRegularExpression('/^F001-\d{8}$/', $factura->numero);
        $this->assertCount(2, $factura->detalles);
        $this->assertSame($stockA - 2, $a->fresh()->stock);
        $this->assertSame($stockB - 3, $b->fresh()->stock);
        $this->assertDatabaseHas('movimientos_inventario', ['articulo_id' => $a->id, 'tipo' => 'venta', 'cantidad' => -2, 'referencia' => $factura->numero]);
    }

    public function test_no_permite_vender_mas_que_el_stock(): void
    {
        $a = Articulo::where('codigo', 'LIM-003')->first(); // stock 2
        $total = Factura::count();

        $this->facturar([['articulo_id' => $a->id, 'cantidad' => 5]])->assertSessionHasErrors('items');

        $this->assertSame($total, Factura::count());
        $this->assertSame(2, $a->fresh()->stock);
    }

    public function test_articulo_repetido_suma_cantidades_antes_de_validar_stock(): void
    {
        $a = Articulo::where('codigo', 'LIM-003')->first(); // stock 2
        $this->facturar([
            ['articulo_id' => $a->id, 'cantidad' => 2],
            ['articulo_id' => $a->id, 'cantidad' => 1],
        ])->assertSessionHasErrors('items');
        $this->assertSame(2, $a->fresh()->stock);
    }

    public function test_factura_sin_articulos_es_rechazada(): void
    {
        $this->facturar([])->assertSessionHasErrors('items');
    }

    public function test_el_precio_se_toma_del_servidor(): void
    {
        $a = Articulo::where('codigo', 'BEB-003')->first(); // 1.80
        $this->actingAs($this->usuario('Vendedor'))->post(route('facturas.store'), [
            'cliente_id' => Cliente::first()->id, 'forma_pago_id' => FormaPago::first()->id,
            'items' => [['articulo_id' => $a->id, 'cantidad' => 1, 'precio' => 0.01]],
        ]);
        $this->assertEquals(1.80, (float) Factura::latest('id')->first()->subtotal);
    }

    public function test_devolucion_repone_stock_y_controla_cantidad(): void
    {
        $vendedor = $this->usuario('Vendedor');
        $a = Articulo::where('codigo', 'ABA-002')->first();
        $this->facturar([['articulo_id' => $a->id, 'cantidad' => 4]], $vendedor);
        $factura = Factura::latest('id')->first();
        $detalle = $factura->detalles->first();
        $stockTrasVenta = $a->fresh()->stock;

        $this->actingAs($vendedor)->post(route('devoluciones.store', $factura), [
            'detalle_factura_id' => $detalle->id, 'cantidad' => 3, 'motivo' => 'Producto dañado',
        ])->assertRedirect(route('facturas.show', $factura));

        $this->assertSame($stockTrasVenta + 3, $a->fresh()->stock);
        $this->assertSame(3, $detalle->fresh()->cantidad_devuelta);
        $this->assertDatabaseHas('devoluciones', ['detalle_factura_id' => $detalle->id, 'cantidad' => 3, 'monto' => 33.63]); // 3*9.50*1.18

        // Solo queda 1 unidad por devolver
        $this->actingAs($vendedor)->post(route('devoluciones.store', $factura), [
            'detalle_factura_id' => $detalle->id, 'cantidad' => 2, 'motivo' => 'Otra devolución',
        ])->assertSessionHasErrors('cantidad');
    }

    public function test_anular_factura_repone_stock(): void
    {
        $a = Articulo::where('codigo', 'LAC-001')->first();
        $this->facturar([['articulo_id' => $a->id, 'cantidad' => 10]]);
        $factura = Factura::latest('id')->first();
        $stockTrasVenta = $a->fresh()->stock;

        $this->actingAs($this->usuario('Administrador'))
            ->post(route('facturas.anular', $factura), ['motivo' => 'Error en el cliente'])
            ->assertRedirect(route('facturas.show', $factura));

        $this->assertSame(Factura::ANULADA, $factura->fresh()->estado);
        $this->assertSame($stockTrasVenta + 10, $a->fresh()->stock);

        // No se puede devolver sobre una factura anulada
        $this->actingAs($this->usuario('Administrador'))->get(route('devoluciones.create', $factura))->assertForbidden();
    }

    public function test_pdf_de_factura_y_reportes_exportables(): void
    {
        $admin = $this->usuario('Administrador');
        $factura = Factura::first();

        $this->actingAs($admin)->get(route('facturas.pdf', $factura))
            ->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)->get(route('reportes.ventas', ['formato' => 'pdf', 'desde' => now()->subMonth()->toDateString()]))
            ->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)->get(route('reportes.ventas', ['formato' => 'excel']))->assertOk()->assertDownload();
        $this->actingAs($admin)->get(route('reportes.inventario', ['formato' => 'excel']))->assertOk()->assertDownload();
        $this->actingAs($admin)->get(route('reportes.inventario', ['formato' => 'pdf']))->assertOk();
        $this->actingAs($admin)->get(route('clientes.exportar'))->assertOk()->assertDownload();
        $this->actingAs($admin)->get(route('articulos.exportar'))->assertOk()->assertDownload();
        $this->actingAs($admin)->get(route('proveedores.exportar'))->assertOk()->assertDownload();

        // El vendedor no tiene permiso de exportar
        $this->actingAs($this->usuario('Vendedor'))->get(route('reportes.ventas', ['formato' => 'excel']))->assertForbidden();
    }
}
