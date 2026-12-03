<?php

namespace App\Http\Controllers;

use App\Exports\ArticulosExport;
use App\Http\Requests\ArticuloRequest;
use App\Models\Articulo;
use App\Models\MovimientoInventario;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ArticuloController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:articulos.ver', only: ['index', 'show', 'buscar', 'exportar']),
            new Middleware('permission:articulos.crear', only: ['create', 'store']),
            new Middleware('permission:articulos.editar', only: ['edit', 'update']),
            new Middleware('permission:articulos.eliminar', only: ['destroy']),
            new Middleware('permission:reportes.exportar', only: ['exportar']),
        ];
    }

    public function index(Request $request): View
    {
        $articulos = Articulo::with(['tipoArticulo', 'proveedor'])
            ->buscar($request->input('buscar'))
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo_articulo_id', $request->input('tipo')))
            ->when($request->boolean('stock_bajo'), fn ($q) => $q->stockBajo())
            ->orderBy('descripcion')
            ->paginate(10)
            ->withQueryString();

        return view('articulos.index', [
            'articulos' => $articulos,
            'tipos' => TipoArticulo::orderBy('descripcion')->get(),
        ]);
    }

    public function create(): View
    {
        return view('articulos.create', $this->datosFormulario() + [
            'articulo' => new Articulo(['fecha_ingreso' => today(), 'stock_minimo' => 5]),
        ]);
    }

    public function store(ArticuloRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')->store('articulos', 'public');
        }

        DB::transaction(function () use ($datos) {
            $articulo = Articulo::create($datos);
            // Primer registro del kardex: stock inicial
            MovimientoInventario::create([
                'articulo_id' => $articulo->id,
                'user_id' => auth()->id(),
                'tipo' => 'entrada',
                'cantidad' => $articulo->stock,
                'stock_anterior' => 0,
                'stock_nuevo' => $articulo->stock,
                'motivo' => 'Stock inicial',
            ]);
        });

        return redirect()->route('articulos.index')->with('success', 'Artículo registrado correctamente.');
    }

    public function show(Articulo $articulo): View
    {
        $articulo->load(['tipoArticulo', 'proveedor']);
        $movimientos = $articulo->movimientos()->with('usuario')->latest()->limit(10)->get();

        return view('articulos.show', compact('articulo', 'movimientos'));
    }

    public function edit(Articulo $articulo): View
    {
        return view('articulos.edit', $this->datosFormulario() + compact('articulo'));
    }

    public function update(ArticuloRequest $request, Articulo $articulo): RedirectResponse
    {
        $datos = $request->validated();
        if ($request->hasFile('imagen')) {
            if ($articulo->imagen) {
                Storage::disk('public')->delete($articulo->imagen);
            }
            $datos['imagen'] = $request->file('imagen')->store('articulos', 'public');
        }

        $articulo->update($datos);

        return redirect()->route('articulos.index')->with('success', 'Artículo actualizado correctamente.');
    }

    public function destroy(Articulo $articulo): RedirectResponse
    {
        $articulo->delete(); // borrado lógico, las facturas antiguas lo siguen mostrando

        return redirect()->route('articulos.index')->with('success', 'Artículo eliminado correctamente.');
    }

    /** Búsqueda AJAX para el formulario de facturación. */
    public function buscar(Request $request): JsonResponse
    {
        $articulos = Articulo::buscar($request->input('q'))
            ->where('stock', '>', 0)
            ->orderBy('descripcion')
            ->limit(10)
            ->get(['id', 'codigo', 'descripcion', 'precio_venta', 'stock']);

        return response()->json($articulos);
    }

    public function exportar(): BinaryFileResponse
    {
        return Excel::download(new ArticulosExport, 'articulos_'.now()->format('Ymd_His').'.xlsx');
    }

    private function datosFormulario(): array
    {
        return [
            'tipos' => TipoArticulo::orderBy('descripcion')->get(),
            'proveedores' => Proveedor::orderBy('nombre_comercial')->get(),
        ];
    }
}
