@extends('layouts.app')
@section('title', $articulo->descripcion)

@section('content')
<x-page-header :titulo="$articulo->descripcion" icono="bi-box-seam" :migas="['Artículos' => route('articulos.index'), 'Detalle' => null]">
    @can('inventario.ver')
        <a href="{{ route('inventario.kardex', $articulo) }}" class="btn btn-outline-secondary"><i class="bi bi-journal-text me-1"></i>Kardex</a>
    @endcan
    @can('inventario.actualizar')
        <a href="{{ route('inventario.create', ['articulo_id' => $articulo->id]) }}" class="btn btn-outline-success"><i class="bi bi-arrow-left-right me-1"></i>Actualizar stock</a>
    @endcan
    @can('articulos.editar')
        <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Editar</a>
    @endcan
</x-page-header>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                @if ($articulo->imagen)
                    <img src="{{ asset('storage/'.$articulo->imagen) }}" class="img-fluid rounded mb-3" style="max-height:200px" alt="">
                @else
                    <div class="articulo-thumb mb-3" style="width:120px;height:120px;font-size:3rem"><i class="bi bi-image"></i></div>
                @endif
                <h5>{{ $articulo->codigo }}</h5>
                <span class="badge fs-6 {{ $articulo->stock_bajo ? 'bg-warning text-dark' : 'bg-soft-success' }}">Stock: {{ $articulo->stock }}</span>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Tipo</span>{{ $articulo->tipoArticulo->descripcion }}</li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Proveedor</span>{{ $articulo->proveedor->nombre_comercial }}</li>
                @can('articulos.ver-costos')
                    <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Precio costo</span>S/ {{ number_format($articulo->precio_costo, 2) }}</li>
                @endcan
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Precio venta</span>S/ {{ number_format($articulo->precio_venta, 2) }}</li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Precio con IGV</span>S/ {{ number_format($articulo->precio_con_igv, 2) }}</li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Stock mínimo</span>{{ $articulo->stock_minimo }}</li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Fecha de ingreso</span>{{ $articulo->fecha_ingreso->format('d/m/Y') }}</li>
            </ul>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Últimos movimientos de stock</div>
            @include('inventario._tabla', ['movimientos' => $movimientos, 'mostrarArticulo' => false])
        </div>
    </div>
</div>
@endsection
