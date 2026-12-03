<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovimientoInventarioRequest;
use App\Models\Articulo;
use App\Models\MovimientoInventario;
use App\Services\InventarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * "Actualizar Stock artículos": entradas, salidas y ajustes con kardex.
 */
class InventarioController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:inventario.ver', only: ['index', 'kardex']),
            new Middleware('permission:inventario.actualizar', only: ['create', 'store']),
        ];
    }

    public function index(Request $request): View
    {
        $movimientos = MovimientoInventario::with(['articulo', 'usuario'])
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo', $request->input('tipo')))
            ->when($request->filled('desde'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('desde')))
            ->when($request->filled('hasta'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('hasta')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('inventario.index', [
            'movimientos' => $movimientos,
            'tipos' => MovimientoInventario::TIPOS,
        ]);
    }

    public function create(Request $request): View
    {
        return view('inventario.create', [
            'articulos' => Articulo::orderBy('descripcion')->get(['id', 'codigo', 'descripcion', 'stock']),
            'seleccionado' => $request->input('articulo_id'),
        ]);
    }

    public function store(MovimientoInventarioRequest $request, InventarioService $inventario): RedirectResponse
    {
        $articulo = Articulo::findOrFail($request->input('articulo_id'));
        $cantidad = (int) $request->input('cantidad');

        $variacion = match ($request->input('tipo')) {
            'entrada' => $cantidad,
            'salida' => -$cantidad,
            'ajuste' => $cantidad - $articulo->stock, // se registra la diferencia con el conteo físico
        };

        if ($variacion === 0) {
            return back()->withInput()->with('error', 'El stock contado es igual al stock actual; no hay nada que ajustar.');
        }

        DB::transaction(fn () => $inventario->mover(
            $articulo, $variacion, $request->input('tipo'), auth()->id(), $request->input('motivo')
        ));

        return redirect()->route('inventario.kardex', $articulo)
            ->with('success', 'Stock actualizado correctamente.');
    }

    public function kardex(Articulo $articulo): View
    {
        $movimientos = $articulo->movimientos()->with('usuario')->oldest()->paginate(20);

        return view('inventario.kardex', compact('articulo', 'movimientos'));
    }
}
