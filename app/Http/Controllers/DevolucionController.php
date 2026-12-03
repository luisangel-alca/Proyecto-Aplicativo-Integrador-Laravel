<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevolucionRequest;
use App\Models\DetalleFactura;
use App\Models\Devolucion;
use App\Models\Factura;
use App\Services\FacturacionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class DevolucionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:devoluciones.ver', only: ['index']),
            new Middleware('permission:devoluciones.crear', only: ['create', 'store']),
        ];
    }

    public function index(Request $request): View
    {
        $usuario = $request->user();

        $devoluciones = Devolucion::with(['detalle.factura.cliente', 'detalle.articulo', 'usuario'])
            ->when(! $usuario->can('facturas.ver-todas'),
                fn ($q) => $q->whereHas('detalle.factura', fn ($f) => $f->where('user_id', $usuario->id)))
            ->latest('fecha_devolucion')
            ->paginate(15);

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create(Factura $factura): View
    {
        $this->authorize('devolver', $factura);
        $factura->load(['cliente', 'detalles.articulo']);

        return view('devoluciones.create', compact('factura'));
    }

    public function store(DevolucionRequest $request, Factura $factura, FacturacionService $facturacion): RedirectResponse
    {
        $this->authorize('devolver', $factura);

        $detalle = DetalleFactura::where('factura_id', $factura->id)->findOrFail($request->input('detalle_factura_id'));
        $devolucion = $facturacion->devolver($detalle, (int) $request->input('cantidad'), $request->input('motivo'), $request->user()->id);

        return redirect()->route('facturas.show', $factura)
            ->with('success', "Devolución registrada. Monto a devolver: S/ ".number_format($devolucion->monto, 2));
    }
}
