<?php

namespace App\Http\Controllers;

use App\Exports\ProveedoresExport;
use App\Http\Requests\ProveedorRequest;
use App\Models\Ciudad;
use App\Models\Proveedor;
use App\Models\TipoDocumento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProveedorController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:proveedores.ver', only: ['index', 'show', 'exportar']),
            new Middleware('permission:proveedores.crear', only: ['create', 'store']),
            new Middleware('permission:proveedores.editar', only: ['edit', 'update']),
            new Middleware('permission:proveedores.eliminar', only: ['destroy']),
            new Middleware('permission:reportes.exportar', only: ['exportar']),
        ];
    }

    public function index(Request $request): View
    {
        $proveedores = Proveedor::with(['tipoDocumento', 'ciudad'])
            ->withCount('articulos')
            ->buscar($request->input('buscar'))
            ->orderBy('nombre_comercial')
            ->paginate(10)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores'));
    }

    public function create(): View
    {
        return view('proveedores.create', $this->datosFormulario() + ['proveedor' => new Proveedor]);
    }

    public function store(ProveedorRequest $request): RedirectResponse
    {
        Proveedor::create($request->validated());

        return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado correctamente.');
    }

    public function show(Proveedor $proveedor): View
    {
        $proveedor->load(['tipoDocumento', 'ciudad', 'articulos.tipoArticulo']);

        return view('proveedores.show', compact('proveedor'));
    }

    public function edit(Proveedor $proveedor): View
    {
        return view('proveedores.edit', $this->datosFormulario() + compact('proveedor'));
    }

    public function update(ProveedorRequest $request, Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update($request->validated());

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        if ($proveedor->articulos()->exists()) {
            return back()->with('error', 'No se puede eliminar: el proveedor tiene artículos registrados.');
        }

        $proveedor->delete();

        return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado correctamente.');
    }

    public function exportar(): BinaryFileResponse
    {
        return Excel::download(new ProveedoresExport, 'proveedores_'.now()->format('Ymd_His').'.xlsx');
    }

    private function datosFormulario(): array
    {
        return [
            'tiposDocumento' => TipoDocumento::orderBy('abreviatura')->get(),
            'ciudades' => Ciudad::orderBy('nombre')->get(),
        ];
    }
}
