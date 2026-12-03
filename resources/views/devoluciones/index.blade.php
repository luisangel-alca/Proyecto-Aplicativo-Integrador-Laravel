@extends('layouts.app')
@section('title', 'Devoluciones')

@section('content')
<x-page-header titulo="Devoluciones" icono="bi-arrow-counterclockwise" :migas="['Devoluciones' => null]" />

<div class="alert alert-light border small">
    <i class="bi bi-info-circle me-1"></i> Para registrar una devolución, abra la factura correspondiente y pulse <strong>"Registrar devolución"</strong>.
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Fecha</th><th>Factura</th><th>Cliente</th><th>Artículo</th><th class="text-end">Cant.</th><th>Motivo</th><th>Registró</th><th class="text-end">Monto</th></tr></thead>
            <tbody>
            @forelse ($devoluciones as $dev)
                <tr>
                    <td class="text-nowrap">{{ $dev->fecha_devolucion->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('facturas.show', $dev->detalle->factura) }}">{{ $dev->detalle->factura->numero }}</a></td>
                    <td>{{ $dev->detalle->factura->cliente->nombre_completo }}</td>
                    <td>{{ $dev->detalle->articulo->descripcion }}</td>
                    <td class="text-end">{{ $dev->cantidad }}</td>
                    <td>{{ $dev->motivo }}</td>
                    <td class="small text-muted">{{ $dev->usuario->name }}</td>
                    <td class="text-end fw-semibold">S/ {{ number_format($dev->monto, 2) }}</td>
                </tr>
            @empty
                <x-vacio colspan="8" mensaje="No se han registrado devoluciones." />
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($devoluciones->hasPages())<div class="card-footer bg-white">{{ $devoluciones->links() }}</div>@endif
</div>
@endsection
