<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacturaRequest;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\FormaPago;
use App\Services\FacturacionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class FacturaController extends Controller implements HasMiddleware
{
    public function __construct(private FacturacionService $facturacion) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:facturas.ver', only: ['index', 'show', 'pdf']),
            new Middleware('permission:facturas.crear', only: ['create', 'store']),
            new Middleware('permission:facturas.anular', only: ['anular']),
        ];
    }

    public function index(Request $request): View
    {
        $usuario = $request->user();

        $facturas = Factura::with(['cliente', 'empleado', 'formaPago'])
            // Policy en la consulta: el vendedor solo ve sus propias facturas.
            ->when(! $usuario->can('facturas.ver-todas'), fn ($q) => $q->where('user_id', $usuario->id))
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $texto = $request->input('buscar');
                $q->where(fn ($s) => $s->where('numero', 'like', "%{$texto}%")
                    ->orWhereHas('cliente', fn ($c) => $c->buscar($texto)));
            })
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->input('estado')))
            ->entreFechas($request->input('desde'), $request->input('hasta'))
            ->latest('fecha_facturacion')
            ->paginate(10)
            ->withQueryString();

        return view('facturas.index', compact('facturas'));
    }

    public function create(Request $request): View
    {
        return view('facturas.create', [
            'formasPago' => FormaPago::orderBy('id')->get(),
            'cliente' => $request->filled('cliente_id') ? Cliente::find($request->input('cliente_id')) : null,
            'igv' => config('facturacion.igv'),
        ]);
    }

    public function store(FacturaRequest $request): RedirectResponse
    {
        $factura = $this->facturacion->registrar($request->validated(), $request->user()->id);

        return redirect()->route('facturas.show', $factura)
            ->with('success', "Factura {$factura->numero} registrada correctamente.");
    }

    public function show(Factura $factura): View
    {
        $this->authorize('view', $factura);
        $factura->load(['cliente.tipoDocumento', 'empleado', 'formaPago', 'detalles.articulo', 'detalles.devoluciones.usuario']);

        return view('facturas.show', compact('factura'));
    }

    public function pdf(Factura $factura): Response
    {
        $this->authorize('view', $factura);
        $factura->load(['cliente.tipoDocumento', 'cliente.ciudad', 'empleado', 'formaPago', 'detalles.articulo']);

        return Pdf::loadView('pdf.factura', compact('factura'))
            ->setPaper('a4')
            ->stream("factura_{$factura->numero}.pdf");
    }

    public function anular(Request $request, Factura $factura): RedirectResponse
    {
        $request->validate(['motivo' => ['required', 'string', 'min:5', 'max:100']]);
        $this->facturacion->anular($factura, $request->user()->id, $request->input('motivo'));

        return redirect()->route('facturas.show', $factura)->with('success', 'Factura anulada y stock repuesto.');
    }
}
