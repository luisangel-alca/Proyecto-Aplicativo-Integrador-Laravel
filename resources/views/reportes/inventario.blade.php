@extends('layouts.app')
@section('title', 'Inventario valorizado')

@section('content')
<x-page-header titulo="Inventario valorizado" icono="bi-clipboard-data" :migas="['Consultas' => route('reportes.index'), 'Inventario' => null]">
    @can('exportar-reportes')
        <a href="{{ request()->fullUrlWithQuery(['formato' => 'pdf']) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
        <a href="{{ request()->fullUrlWithQuery(['formato' => 'excel']) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
    @endcan
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small">Tipo de artículo</label>
                <select name="tipo" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($tipos as $t)
                        <option value="{{ $t->id }}" @selected(request('tipo') == $t->id)>{{ $t->descripcion }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <div class="form-check"><input class="form-check-input" type="checkbox" name="stock_bajo" value="1" id="sb" @checked(request('stock_bajo'))>
                <label class="form-check-label" for="sb">Solo artículos con stock bajo</label></div>
            </div>
            <div class="col-md-3"><button class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Consultar</button></div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stat-card"><div class="icon bg-soft-primary"><i class="bi bi-boxes"></i></div><div><div class="value">{{ number_format($totales['unidades']) }}</div><div class="label">Unidades en stock</div></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="icon bg-soft-warning"><i class="bi bi-wallet2"></i></div><div><div class="value">S/ {{ number_format($totales['costo'], 2) }}</div><div class="label">Valor a precio de costo</div></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="icon bg-soft-success"><i class="bi bi-tags"></i></div><div><div class="value">S/ {{ number_format($totales['venta'], 2) }}</div><div class="label">Valor a precio de venta</div></div></div></div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Código</th><th>Artículo</th><th>Tipo</th><th class="text-end">Stock</th><th class="text-end">Mín.</th><th class="text-end">Costo</th><th class="text-end">P. venta</th><th class="text-end">Valor costo</th><th class="text-end">Valor venta</th></tr></thead>
            <tbody>
            @forelse ($articulos as $a)
                <tr class="{{ $a->stock_bajo ? 'table-warning' : '' }}">
                    <td>{{ $a->codigo }}</td>
                    <td>@can('inventario.ver')<a href="{{ route('inventario.kardex', $a) }}">{{ $a->descripcion }}</a>@else{{ $a->descripcion }}@endcan</td>
                    <td>{{ $a->tipoArticulo->descripcion }}</td>
                    <td class="text-end fw-semibold">{{ $a->stock }}</td>
                    <td class="text-end">{{ $a->stock_minimo }}</td>
                    <td class="text-end">{{ number_format($a->precio_costo, 2) }}</td>
                    <td class="text-end">{{ number_format($a->precio_venta, 2) }}</td>
                    <td class="text-end">{{ number_format($a->stock * $a->precio_costo, 2) }}</td>
                    <td class="text-end">{{ number_format($a->stock * $a->precio_venta, 2) }}</td>
                </tr>
            @empty
                <x-vacio colspan="9" />
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
