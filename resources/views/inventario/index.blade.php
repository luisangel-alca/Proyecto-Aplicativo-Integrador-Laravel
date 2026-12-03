@extends('layouts.app')
@section('title', 'Inventario')

@section('content')
<x-page-header titulo="Movimientos de inventario" icono="bi-arrow-left-right" :migas="['Inventario' => null]">
    @can('reportes.inventario')
        <a href="{{ route('reportes.inventario') }}" class="btn btn-outline-secondary"><i class="bi bi-clipboard-data me-1"></i>Inventario valorizado</a>
    @endcan
    @can('inventario.actualizar')
        <a href="{{ route('inventario.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Actualizar stock</a>
    @endcan
</x-page-header>

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($tipos as $valor => $texto)
                        <option value="{{ $valor }}" @selected(request('tipo') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label small">Desde</label><input type="date" name="desde" class="form-control" value="{{ request('desde') }}"></div>
            <div class="col-md-3"><label class="form-label small">Hasta</label><input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}"></div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-outline-primary">Filtrar</button>
                <a href="{{ route('inventario.index') }}" class="btn btn-light">Limpiar</a>
            </div>
        </form>
    </div>
    @include('inventario._tabla')
    @if ($movimientos->hasPages())
        <div class="card-footer bg-white">{{ $movimientos->links() }}</div>
    @endif
</div>
@endsection
