@extends('layouts.app')
@section('title', 'Kardex')

@section('content')
<x-page-header titulo="Kardex: {{ $articulo->descripcion }}" icono="bi-journal-text" :migas="['Inventario' => route('inventario.index'), 'Kardex' => null]">
    @can('inventario.actualizar')
        <a href="{{ route('inventario.create', ['articulo_id' => $articulo->id]) }}" class="btn btn-primary"><i class="bi bi-arrow-left-right me-1"></i>Actualizar stock</a>
    @endcan
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stat-card"><div class="icon bg-soft-primary"><i class="bi bi-upc"></i></div><div><div class="value">{{ $articulo->codigo }}</div><div class="label">Código</div></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="icon bg-soft-success"><i class="bi bi-box"></i></div><div><div class="value">{{ $articulo->stock }}</div><div class="label">Stock actual</div></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="icon bg-soft-warning"><i class="bi bi-exclamation-diamond"></i></div><div><div class="value">{{ $articulo->stock_minimo }}</div><div class="label">Stock mínimo</div></div></div></div>
</div>

<div class="card">
    @include('inventario._tabla', ['mostrarArticulo' => false])
    @if ($movimientos->hasPages())
        <div class="card-footer bg-white">{{ $movimientos->links() }}</div>
    @endif
</div>
@endsection
