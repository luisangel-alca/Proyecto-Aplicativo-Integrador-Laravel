<?php

namespace App\Http\Controllers;

use App\Exports\ClientesExport;
use App\Http\Requests\ClienteRequest;
use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\TipoDocumento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ClienteController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:clientes.ver', only: ['index', 'show', 'buscar', 'exportar']),
            new Middleware('permission:clientes.crear', only: ['create', 'store']),
            new Middleware('permission:clientes.editar', only: ['edit', 'update']),
            new Middleware('permission:clientes.eliminar', only: ['destroy']),
            new Middleware('permission:reportes.exportar', only: ['exportar']),
        ];
    }

    public function index(Request $request): View
    {
        $clientes = Cliente::with(['tipoDocumento', 'ciudad'])
            ->buscar($request->input('buscar'))
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create(): View
    {
        return view('clientes.create', $this->datosFormulario() + ['cliente' => new Cliente]);
    }

    public function store(ClienteRequest $request): RedirectResponse
    {
        $cliente = Cliente::create($request->validated());

        if ($request->input('volver') === 'factura') {
            return redirect()->route('facturas.create', ['cliente_id' => $cliente->id])
                ->with('success', 'Cliente registrado. Ya puede facturarle.');
        }

        return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente): View
    {
        $cliente->load(['tipoDocumento', 'ciudad']);
        $facturas = $cliente->facturas()->with('formaPago')->latest('fecha_facturacion')->paginate(10);

        return view('clientes.show', compact('cliente', 'facturas'));
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', $this->datosFormulario() + compact('cliente'));
    }

    public function update(ClienteRequest $request, Cliente $cliente): RedirectResponse
    {
        $cliente->update($request->validated());

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        // Borrado lógico: el historial de facturas se conserva.
        $cliente->delete();

        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
    }

    /** Búsqueda AJAX usada en el formulario de facturación. */
    public function buscar(Request $request): JsonResponse
    {
        $clientes = Cliente::with('tipoDocumento')
            ->buscar($request->input('q'))
            ->orderBy('nombres')
            ->limit(10)
            ->get()
            ->map(fn (Cliente $c) => [
                'id' => $c->id,
                'documento' => $c->tipoDocumento->abreviatura.' '.$c->numero_documento,
                'nombre' => $c->nombre_completo,
            ]);

        return response()->json($clientes);
    }

    public function exportar(): BinaryFileResponse
    {
        return Excel::download(new ClientesExport, 'clientes_'.now()->format('Ymd_His').'.xlsx');
    }

    private function datosFormulario(): array
    {
        return [
            'tiposDocumento' => TipoDocumento::orderBy('abreviatura')->get(),
            'ciudades' => Ciudad::orderBy('nombre')->get(),
        ];
    }
}
