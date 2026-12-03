@extends('layouts.app')
@section('title', 'Reporte de ventas')

@section('content')
<x-page-header titulo="Reporte de ventas" icono="bi-cash-stack" :migas="['Consultas' => route('reportes.index'), 'Ventas' => null]">
    @can('exportar-reportes')
        <a href="{{ request()->fullUrlWithQuery(['formato' => 'pdf']) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
        <a href="{{ request()->fullUrlWithQuery(['formato' => 'excel']) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
    @endcan
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small">Desde</label><input type="date" name="desde" class="form-control" value="{{ $filtros['desde'] }}"></div>
            <div class="col-md-3"><label class="form-label small">Hasta</label><input type="date" name="hasta" class="form-control" value="{{ $filtros['hasta'] }}"></div>
            <div class="col-md-4">
                <label class="form-label small">Cliente</label>
                <select name="cliente_id" class="form-select">
                    <option value="">Todos los clientes</option>
                    @foreach ($clientes as $c)
                        <option value="{{ $c->id }}" @selected(($filtros['cliente_id'] ?? null) == $c->id)>{{ $c->nombre_completo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Consultar</button></div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card stat-card"><div class="icon bg-soft-primary"><i class="bi bi-receipt"></i></div><div><div class="value">{{ $resumen['cantidad'] }}</div><div class="label">Facturas</div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="icon bg-soft-info"><i class="bi bi-calculator"></i></div><div><div class="value">S/ {{ number_format($resumen['subtotal'], 2) }}</div><div class="label">Subtotal</div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="icon bg-soft-warning"><i class="bi bi-percent"></i></div><div><div class="value">S/ {{ number_format($resumen['igv'], 2) }}</div><div class="label">IGV</div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="icon bg-soft-success"><i class="bi bi-cash-coin"></i></div><div><div class="value">S/ {{ number_format($resumen['total'], 2) }}</div><div class="label">Total vendido</div></div></div></div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Forma de pago</th><th class="text-end">Subtotal</th><th class="text-end">IGV</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            @forelse ($facturas as $f)
                <tr>
                    <td><a href="{{ route('facturas.show', $f) }}">{{ $f->numero }}</a></td>
                    <td>{{ $f->fecha_facturacion->format('d/m/Y H:i') }}</td>
                    <td>{{ $f->cliente->nombre_completo }}</td>
                    <td class="small text-muted">{{ $f->empleado->name }}</td>
                    <td>{{ $f->formaPago->descripcion }}</td>
                    <td class="text-end">{{ number_format($f->subtotal, 2) }}</td>
                    <td class="text-end">{{ number_format($f->igv, 2) }}</td>
                    <td class="text-end fw-semibold">{{ number_format($f->total, 2) }}</td>
                </tr>
            @empty
                <x-vacio colspan="8" mensaje="No hay ventas en el periodo seleccionado." />
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
