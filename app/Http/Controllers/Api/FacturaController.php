<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacturaRequest;
use App\Http\Resources\FacturaResource;
use App\Models\Factura;
use App\Services\FacturacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class FacturaController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:facturas.ver', only: ['index', 'show']),
            new Middleware('permission:facturas.crear', only: ['store']),
        ];
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $usuario = $request->user();

        return FacturaResource::collection(
            Factura::with(['cliente', 'empleado', 'formaPago'])
                ->when(! $usuario->can('facturas.ver-todas'), fn ($q) => $q->where('user_id', $usuario->id))
                ->entreFechas($request->input('desde'), $request->input('hasta'))
                ->latest('fecha_facturacion')
                ->paginate(15)
        );
    }

    public function store(FacturaRequest $request, FacturacionService $facturacion): JsonResponse
    {
        $factura = $facturacion->registrar($request->validated(), $request->user()->id);

        return (new FacturaResource($factura->load(['cliente', 'empleado', 'formaPago', 'detalles.articulo'])))
            ->response()->setStatusCode(201);
    }

    public function show(Request $request, Factura $factura): FacturaResource
    {
        $this->authorize('view', $factura);

        return new FacturaResource($factura->load(['cliente', 'empleado', 'formaPago', 'detalles.articulo']));
    }
}
