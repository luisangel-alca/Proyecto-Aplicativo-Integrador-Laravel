<?php

namespace App\Http\Controllers;

use App\Exports\InventarioExport;
use App\Exports\VentasExport;
use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\DetalleFactura;
use App\Models\Factura;
use App\Models\TipoArticulo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Módulo "Consultas": reportes de ventas e inventario con exportación PDF y Excel.
 */
class ReporteController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:reportes.ventas', only: ['ventas', 'masVendidos']),
            new Middleware('permission:reportes.inventario', only: ['inventario']),
        ];
    }

    public function index(): View
    {
        return view('reportes.index');
    }

    /** Ventas por rango de fechas, cliente y vendedor. */
    public function ventas(Request $request)
    {
        $filtros = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'cliente_id' => ['nullable', 'exists:clientes,id'],
            'formato' => ['nullable', 'in:pdf,excel'],
        ]);
        $filtros['desde'] ??= now()->startOfMonth()->toDateString();
        $filtros['hasta'] ??= today()->toDateString();

        $usuario = $request->user();
        $facturas = Factura::with(['cliente', 'empleado', 'formaPago'])
            ->emitidas()
            ->entreFechas($filtros['desde'], $filtros['hasta'])
            ->when($filtros['cliente_id'] ?? null, fn ($q, $id) => $q->where('cliente_id', $id))
            ->when(! $usuario->can('facturas.ver-todas'), fn ($q) => $q->where('user_id', $usuario->id))
            ->orderBy('fecha_facturacion')
            ->get();

        $resumen = [
            'cantidad' => $facturas->count(),
            'subtotal' => $facturas->sum('subtotal'),
            'igv' => $facturas->sum('igv'),
            'total' => $facturas->sum('total'),
        ];
        $cliente = isset($filtros['cliente_id']) ? Cliente::find($filtros['cliente_id']) : null;

        if (($filtros['formato'] ?? null) !== null) {
            $this->authorize('exportar-reportes');
            $nombre = 'ventas_'.$filtros['desde'].'_'.$filtros['hasta'];

            return $filtros['formato'] === 'pdf'
                ? Pdf::loadView('pdf.ventas', compact('facturas', 'resumen', 'filtros', 'cliente'))->setPaper('a4', 'landscape')->download("{$nombre}.pdf")
                : Excel::download(new VentasExport($facturas, $resumen), "{$nombre}.xlsx");
        }

        return view('reportes.ventas', [
            'facturas' => $facturas,
            'resumen' => $resumen,
            'filtros' => $filtros,
            'clientes' => Cliente::orderBy('nombres')->get(),
        ]);
    }

    /** Artículos más vendidos en un periodo. */
    public function masVendidos(Request $request): View
    {
        $desde = $request->input('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->input('hasta', today()->toDateString());

        $ranking = DetalleFactura::query()
            ->join('facturas', 'facturas.id', '=', 'detalle_facturas.factura_id')
            ->join('articulos', 'articulos.id', '=', 'detalle_facturas.articulo_id')
            ->where('facturas.estado', Factura::EMITIDA)
            ->whereBetween('facturas.fecha_facturacion', [$desde.' 00:00:00', $hasta.' 23:59:59'])
            ->select(
                'articulos.codigo', 'articulos.descripcion',
                DB::raw('SUM(detalle_facturas.cantidad - detalle_facturas.cantidad_devuelta) as unidades'),
                DB::raw('SUM((detalle_facturas.cantidad - detalle_facturas.cantidad_devuelta) * detalle_facturas.precio_unitario) as importe')
            )
            ->groupBy('articulos.id', 'articulos.codigo', 'articulos.descripcion')
            ->orderByDesc('unidades')
            ->limit(15)
            ->get();

        return view('reportes.mas-vendidos', compact('ranking', 'desde', 'hasta'));
    }

    /** Inventario valorizado con filtro por tipo y stock bajo. */
    public function inventario(Request $request)
    {
        $articulos = Articulo::with(['tipoArticulo', 'proveedor'])
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo_articulo_id', $request->input('tipo')))
            ->when($request->boolean('stock_bajo'), fn ($q) => $q->stockBajo())
            ->orderBy('descripcion')
            ->get();

        $totales = [
            'unidades' => $articulos->sum('stock'),
            'costo' => $articulos->sum(fn ($a) => $a->stock * $a->precio_costo),
            'venta' => $articulos->sum(fn ($a) => $a->stock * $a->precio_venta),
        ];

        if ($request->filled('formato')) {
            $this->authorize('exportar-reportes');

            return $request->input('formato') === 'pdf'
                ? Pdf::loadView('pdf.inventario', compact('articulos', 'totales'))->setPaper('a4', 'landscape')->download('inventario_'.today()->format('Ymd').'.pdf')
                : Excel::download(new InventarioExport($articulos), 'inventario_'.today()->format('Ymd').'.xlsx');
        }

        return view('reportes.inventario', [
            'articulos' => $articulos,
            'totales' => $totales,
            'tipos' => TipoArticulo::orderBy('descripcion')->get(),
        ]);
    }
}
