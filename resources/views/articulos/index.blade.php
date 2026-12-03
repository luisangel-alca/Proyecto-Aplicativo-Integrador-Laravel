@extends('layouts.app')
@section('title', 'Artículos')

@section('content')
<x-page-header titulo="Artículos" icono="bi-box-seam" :migas="['Artículos' => null]">
    @can('reportes.exportar')
        <a href="{{ route('articulos.exportar') }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
    @endcan
    @can('articulos.crear')
        <a href="{{ route('articulos.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo artículo</a>
    @endcan
</x-page-header>

<div class="card">
    <div class="card-body border-bottom">
        <x-buscador placeholder="Buscar por código o descripción">
            <select name="tipo" class="form-select" style="max-width: 200px">
                <option value="">Todos los tipos</option>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->id }}" @selected(request('tipo') == $tipo->id)>{{ $tipo->descripcion }}</option>
                @endforeach
            </select>
            <div class="form-check align-self-center">
                <input class="form-check-input" type="checkbox" name="stock_bajo" value="1" id="stock_bajo" @checked(request('stock_bajo'))>
                <label class="form-check-label" for="stock_bajo">Solo stock bajo</label>
            </div>
        </x-buscador>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th></th><th>Código</th><th>Descripción</th><th>Tipo</th><th>Proveedor</th>
                    @can('articulos.ver-costos')<th class="text-end">Costo</th>@endcan
                    <th class="text-end">P. venta</th><th class="text-center">Stock</th><th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($articulos as $articulo)
                <tr>
                    <td>
                        @if ($articulo->imagen)
                            <img src="{{ asset('storage/'.$articulo->imagen) }}" class="articulo-thumb" alt="">
                        @else
                            <span class="articulo-thumb"><i class="bi bi-image"></i></span>
                        @endif
                    </td>
                    <td class="text-nowrap">{{ $articulo->codigo }}</td>
                    <td class="fw-semibold">{{ $articulo->descripcion }}</td>
                    <td>{{ $articulo->tipoArticulo->descripcion }}</td>
                    <td>{{ $articulo->proveedor->nombre_comercial }}</td>
                    @can('articulos.ver-costos')<td class="text-end">{{ number_format($articulo->precio_costo, 2) }}</td>@endcan
                    <td class="text-end">{{ number_format($articulo->precio_venta, 2) }}</td>
                    <td class="text-center">
                        <span class="badge {{ $articulo->stock == 0 ? 'bg-danger' : ($articulo->stock_bajo ? 'bg-warning text-dark' : 'bg-soft-success') }}">{{ $articulo->stock }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('articulos.show', $articulo) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Ver"><i class="bi bi-eye"></i></a>
                        @can('inventario.actualizar')
                            <a href="{{ route('inventario.create', ['articulo_id' => $articulo->id]) }}" class="btn btn-sm btn-outline-success btn-icon" title="Actualizar stock"><i class="bi bi-arrow-left-right"></i></a>
                        @endcan
                        @can('articulos.editar')
                            <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="bi bi-pencil"></i></a>
                        @endcan
                        @can('articulos.eliminar')
                            <x-boton-eliminar :action="route('articulos.destroy', $articulo)" mensaje="¿Eliminar el artículo {{ $articulo->descripcion }}?" />
                        @endcan
                    </td>
                </tr>
            @empty
                <x-vacio colspan="9" />
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($articulos->hasPages())
        <div class="card-footer bg-white">{{ $articulos->links() }}</div>
    @endif
</div>
@endsection
