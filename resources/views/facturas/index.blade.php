@extends('layouts.app')
@section('title', 'Facturas')

@section('content')
<x-page-header titulo="Facturas" icono="bi-receipt" :migas="['Facturas' => null]">
    @can('facturas.crear')
        <a href="{{ route('facturas.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus me-1"></i>Realizar venta</a>
    @endcan
</x-page-header>

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Buscar</label>
                <input type="search" name="buscar" class="form-control" placeholder="N.º de factura o cliente" value="{{ request('buscar') }}">
            </div>
            <div class="col-md-2"><label class="form-label small">Desde</label><input type="date" name="desde" class="form-control" value="{{ request('desde') }}"></div>
            <div class="col-md-2"><label class="form-label small">Hasta</label><input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}"></div>
            <div class="col-md-2">
                <label class="form-label small">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    <option value="emitida" @selected(request('estado') === 'emitida')>Emitida</option>
                    <option value="anulada" @selected(request('estado') === 'anulada')>Anulada</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-outline-primary">Filtrar</button>
                <a href="{{ route('facturas.index') }}" class="btn btn-light">Limpiar</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>N.º factura</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Forma de pago</th><th>Estado</th><th class="text-end">Total</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse ($facturas as $factura)
                <tr>
                    <td class="fw-semibold"><a href="{{ route('facturas.show', $factura) }}">{{ $factura->numero }}</a></td>
                    <td class="text-nowrap">{{ $factura->fecha_facturacion->format('d/m/Y H:i') }}</td>
                    <td>{{ $factura->cliente->nombre_completo }}</td>
                    <td class="text-muted small">{{ $factura->empleado->name }}</td>
                    <td>{{ $factura->formaPago->descripcion }}</td>
                    <td>@include('facturas._estado')</td>
                    <td class="text-end fw-semibold">S/ {{ number_format($factura->total, 2) }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('facturas.show', $factura) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Ver"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('facturas.pdf', $factura) }}" target="_blank" class="btn btn-sm btn-outline-danger btn-icon" title="PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                    </td>
                </tr>
            @empty
                <x-vacio colspan="8" />
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($facturas->hasPages())
        <div class="card-footer bg-white">{{ $facturas->links() }}</div>
    @endif
</div>
@endsection
