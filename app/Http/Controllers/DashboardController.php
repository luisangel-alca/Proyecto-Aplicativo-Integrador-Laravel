<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\DetalleFactura;
use App\Models\Factura;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $usuario = auth()->user();
        $facturas = Factura::emitidas()
            ->when(! $usuario->can('facturas.ver-todas'), fn ($q) => $q->where('user_id', $usuario->id));

        $ventasHoy = (clone $facturas)->whereDate('fecha_facturacion', today())->sum('total');
        $ventasMes = (clone $facturas)->whereBetween('fecha_facturacion', [now()->startOfMonth(), now()->endOfMonth()])->sum('total');
        $facturasHoy = (clone $facturas)->whereDate('fecha_facturacion', today())->count();

        // Ventas de los últimos 7 días para el gráfico
        $ventasSemana = collect(range(6, 0))->map(function ($dias) use ($facturas) {
            $fecha = now()->subDays($dias);

            return [
                'dia' => $fecha->translatedFormat('D d'),
                'total' => (float) (clone $facturas)->whereDate('fecha_facturacion', $fecha->toDateString())->sum('total'),
            ];
        });

        $masVendidos = DetalleFactura::query()
            ->join('facturas', 'facturas.id', '=', 'detalle_facturas.factura_id')
            ->join('articulos', 'articulos.id', '=', 'detalle_facturas.articulo_id')
            ->where('facturas.estado', Factura::EMITIDA)
            ->select('articulos.descripcion', DB::raw('SUM(detalle_facturas.cantidad - detalle_facturas.cantidad_devuelta) as unidades'))
            ->groupBy('articulos.id', 'articulos.descripcion')
            ->orderByDesc('unidades')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'ventasHoy' => $ventasHoy,
            'ventasMes' => $ventasMes,
            'facturasHoy' => $facturasHoy,
            'totalClientes' => Cliente::count(),
            'totalArticulos' => Articulo::count(),
            'stockBajo' => Articulo::stockBajo()->with('tipoArticulo')->orderBy('stock')->limit(8)->get(),
            'ventasSemana' => $ventasSemana,
            'masVendidos' => $masVendidos,
            'ultimasFacturas' => (clone $facturas)->with('cliente')->latest('fecha_facturacion')->limit(5)->get(),
        ]);
    }
}
