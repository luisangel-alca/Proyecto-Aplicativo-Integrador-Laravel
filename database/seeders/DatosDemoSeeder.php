<?php

namespace Database\Seeders;

use App\Models\Articulo;
use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\FormaPago;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use App\Models\TipoDocumento;
use App\Models\User;
use App\Services\FacturacionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Datos de ejemplo para demostrar el sistema.
 */
class DatosDemoSeeder extends Seeder
{
    public function run(FacturacionService $facturacion): void
    {
        $dni = TipoDocumento::where('abreviatura', 'DNI')->value('id');
        $ruc = TipoDocumento::where('abreviatura', 'RUC')->value('id');
        $aqp = Ciudad::where('nombre', 'Arequipa')->value('id');
        $lima = Ciudad::where('nombre', 'Lima')->value('id');

        $proveedores = [
            ['20100055237', 'Alicorp S.A.A.', 'Alicorp', $lima],
            ['20100190797', 'Gloria S.A.', 'Gloria', $aqp],
            ['20100113610', 'Corporación Lindley S.A.', 'Arca Continental Lindley', $lima],
            ['20100070970', 'Procter & Gamble Perú S.R.L.', 'P&G Perú', $lima],
            ['20454321987', 'Distribuidora del Sur E.I.R.L.', 'DisSur', $aqp],
        ];
        foreach ($proveedores as [$doc, $razon, $comercial, $ciudad]) {
            Proveedor::firstOrCreate(
                ['tipo_documento_id' => $ruc, 'numero_documento' => $doc],
                ['nombres' => $razon, 'nombre_comercial' => $comercial, 'direccion' => 'Av. Principal s/n',
                    'ciudad_id' => $ciudad, 'telefono' => '01'.random_int(4000000, 4999999), 'email' => 'ventas@'.strtolower(preg_replace('/[^a-z]/i', '', $comercial)).'.com.pe']
            );
        }

        $clientes = [
            [$dni, '45781236', 'María Elena', 'Quispe Mamani'],
            [$dni, '70123456', 'José Luis', 'Huamán Ccori'],
            [$dni, '41237895', 'Rosa Angélica', 'Flores Condori'],
            [$dni, '72589631', 'Carlos Alberto', 'Pari Apaza'],
            [$dni, '46985213', 'Lucía Fernanda', 'Medina Torres'],
            [$ruc, '20601234567', 'Bodega San Martín E.I.R.L.', null],
            [$ruc, '20456789123', 'Minimarket La Económica S.A.C.', null],
            [$ruc, '10457812369', 'Ramos Ticona Juan Pablo', null],
            [$dni, '73214569', 'Ana Sofía', 'Vargas Llerena'],
            [$dni, '00000000', 'Cliente', 'Varios'],
        ];
        foreach ($clientes as [$tipo, $doc, $nombres, $apellidos]) {
            Cliente::firstOrCreate(
                ['tipo_documento_id' => $tipo, 'numero_documento' => $doc],
                ['nombres' => $nombres, 'apellidos' => $apellidos, 'direccion' => 'Calle Mercaderes '.random_int(100, 900),
                    'ciudad_id' => $aqp, 'telefono' => '9'.random_int(10000000, 99999999)]
            );
        }

        $tipo = fn ($d) => TipoArticulo::where('descripcion', $d)->value('id');
        $prov = fn ($c) => Proveedor::where('nombre_comercial', $c)->value('id');

        $articulos = [
            ['ABA-001', 'Arroz extra Costeño 5 kg', 'Abarrotes', 'DisSur', 18.50, 22.90, 60],
            ['ABA-002', 'Aceite vegetal Primor 900 ml', 'Abarrotes', 'Alicorp', 7.80, 9.50, 80],
            ['ABA-003', 'Fideo spaghetti Don Vittorio 500 g', 'Abarrotes', 'Alicorp', 2.60, 3.40, 120],
            ['ABA-004', 'Azúcar rubia Cartavio 1 kg', 'Abarrotes', 'DisSur', 3.40, 4.20, 90],
            ['ABA-005', 'Atún Florida en trozos 170 g', 'Abarrotes', 'DisSur', 4.80, 6.20, 4],
            ['BEB-001', 'Gaseosa Inca Kola 1.5 L', 'Bebidas', 'Arca Continental Lindley', 4.90, 6.50, 70],
            ['BEB-002', 'Gaseosa Coca-Cola 1.5 L', 'Bebidas', 'Arca Continental Lindley', 4.90, 6.50, 65],
            ['BEB-003', 'Agua San Luis sin gas 625 ml', 'Bebidas', 'Arca Continental Lindley', 1.10, 1.80, 150],
            ['LAC-001', 'Leche evaporada Gloria 400 g', 'Lácteos', 'Gloria', 3.30, 4.10, 200],
            ['LAC-002', 'Yogurt Gloria fresa 1 kg', 'Lácteos', 'Gloria', 5.60, 7.20, 3],
            ['LAC-003', 'Mantequilla Gloria 200 g', 'Lácteos', 'Gloria', 6.10, 7.90, 35],
            ['LIM-001', 'Detergente Bolívar 2.6 kg', 'Limpieza', 'Alicorp', 24.00, 29.90, 25],
            ['LIM-002', 'Lejía Clorox 1 L', 'Limpieza', 'DisSur', 3.20, 4.50, 40],
            ['LIM-003', 'Lavavajilla Ayudín 900 g', 'Limpieza', 'Alicorp', 6.30, 8.20, 2],
            ['CUI-001', 'Shampoo Head & Shoulders 375 ml', 'Cuidado personal', 'P&G Perú', 15.20, 19.90, 30],
            ['CUI-002', 'Pasta dental Oral-B 75 ml', 'Cuidado personal', 'P&G Perú', 4.10, 5.50, 45],
            ['CUI-003', 'Jabón Protex 3 unidades', 'Cuidado personal', 'P&G Perú', 7.40, 9.80, 28],
            ['SNA-001', 'Galletas Soda Field 6 unidades', 'Snacks y golosinas', 'Alicorp', 2.90, 3.80, 100],
            ['SNA-002', 'Papas Lay\'s clásicas 150 g', 'Snacks y golosinas', 'DisSur', 5.20, 6.90, 50],
            ['OFI-001', 'Cuaderno A4 cuadriculado 100 hojas', 'Útiles de oficina', 'DisSur', 4.50, 6.00, 60],
        ];
        foreach ($articulos as [$codigo, $desc, $t, $p, $costo, $venta, $stock]) {
            Articulo::firstOrCreate(['codigo' => $codigo], [
                'descripcion' => $desc, 'tipo_articulo_id' => $tipo($t), 'proveedor_id' => $prov($p),
                'precio_costo' => $costo, 'precio_venta' => $venta, 'stock' => $stock,
                'stock_minimo' => 5, 'fecha_ingreso' => now()->subDays(40)->toDateString(),
            ]);
        }

        // Ventas de ejemplo repartidas en los últimos 30 días.
        if (\App\Models\Factura::count() > 0) {
            return;
        }
        $vendedores = User::role('Vendedor')->pluck('id');
        $clienteIds = Cliente::pluck('id');
        $formas = FormaPago::pluck('id');
        $articuloIds = Articulo::where('stock', '>', 20)->pluck('id');

        for ($i = 0; $i < 25; $i++) {
            Carbon::setTestNow(now()->subDays(random_int(0, 29))->setTime(random_int(8, 19), random_int(0, 59)));
            $items = $articuloIds->random(random_int(1, 4))->map(fn ($id) => ['articulo_id' => $id, 'cantidad' => random_int(1, 4)])->all();
            $facturacion->registrar([
                'cliente_id' => $clienteIds->random(),
                'forma_pago_id' => $formas->random(),
                'items' => $items,
            ], $vendedores->random());
            Carbon::setTestNow();
        }
    }
}
