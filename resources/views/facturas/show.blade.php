@extends('layouts.app')
@section('title', 'Factura '.$factura->numero)

@section('content')
<x-page-header titulo="Factura {{ $factura->numero }}" icono="bi-receipt" :migas="['Facturas' => route('facturas.index'), $factura->numero => null]">
    <a href="{{ route('facturas.pdf', $factura) }}" target="_blank" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Ver PDF</a>
    @can('devolver', $factura)
        <a href="{{ route('devoluciones.create', $factura) }}" class="btn btn-outline-warning"><i class="bi bi-arrow-counterclockwise me-1"></i>Registrar devolución</a>
    @endcan
    @if (! $factura->anulada)
        @can('facturas.anular')
            <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalAnular"><i class="bi bi-x-octagon me-1"></i>Anular</button>
        @endcan
    @endif
</x-page-header>

@if ($factura->anulada)
    <div class="alert alert-danger"><i class="bi bi-x-octagon-fill me-1"></i> Esta factura está <strong>ANULADA</strong>. {{ $factura->observacion }}</div>
@endif

<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <small class="text-muted d-block">Cliente</small>
                <strong>{{ $factura->cliente->nombre_completo }}</strong><br>
                <span class="text-muted">{{ $factura->cliente->tipoDocumento->abreviatura }} {{ $factura->cliente->numero_documento }}</span>
            </div>
            <div class="col-md-3"><small class="text-muted d-block">Fecha</small>{{ $factura->fecha_facturacion->format('d/m/Y H:i') }}</div>
            <div class="col-md-3"><small class="text-muted d-block">Vendedor</small>{{ $factura->empleado->name }}</div>
            <div class="col-md-2"><small class="text-muted d-block">Forma de pago</small>{{ $factura->formaPago->descripcion }}<br>@include('facturas._estado')</div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>#</th><th>Código</th><th>Descripción</th><th class="text-end">Cantidad</th><th class="text-end">Devuelto</th><th class="text-end">P. unit.</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($factura->detalles as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->articulo->codigo }}</td>
                    <td>{{ $d->articulo->descripcion }}</td>
                    <td class="text-end">{{ $d->cantidad }}</td>
                    <td class="text-end">{!! $d->cantidad_devuelta ? '<span class="badge bg-soft-warning">'.$d->cantidad_devuelta.'</span>' : '—' !!}</td>
                    <td class="text-end">{{ number_format($d->precio_unitario, 2) }}</td>
                    <td class="text-end">{{ number_format($d->subtotal, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr><td colspan="6" class="text-end">Subtotal</td><td class="text-end">S/ {{ number_format($factura->subtotal, 2) }}</td></tr>
                <tr><td colspan="6" class="text-end">IGV ({{ config('facturacion.igv') * 100 }}%)</td><td class="text-end">S/ {{ number_format($factura->igv, 2) }}</td></tr>
                <tr><td colspan="6" class="text-end fw-bold">TOTAL</td><td class="text-end fw-bold fs-5 text-primary">S/ {{ number_format($factura->total, 2) }}</td></tr>
            </tfoot>
        </table>
    </div>
</div>

@php $devoluciones = $factura->detalles->flatMap->devoluciones; @endphp
@if ($devoluciones->isNotEmpty())
    <div class="card">
        <div class="card-header"><i class="bi bi-arrow-counterclockwise me-1"></i> Devoluciones registradas</div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Fecha</th><th>Artículo</th><th class="text-end">Cantidad</th><th>Motivo</th><th>Registró</th><th class="text-end">Monto</th></tr></thead>
                <tbody>
                @foreach ($devoluciones as $dev)
                    <tr>
                        <td>{{ $dev->fecha_devolucion->format('d/m/Y H:i') }}</td>
                        <td>{{ $factura->detalles->firstWhere('id', $dev->detalle_factura_id)->articulo->descripcion }}</td>
                        <td class="text-end">{{ $dev->cantidad }}</td>
                        <td>{{ $dev->motivo }}</td>
                        <td class="small text-muted">{{ $dev->usuario->name }}</td>
                        <td class="text-end">S/ {{ number_format($dev->monto, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@can('facturas.anular')
<div class="modal fade" id="modalAnular" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('facturas.anular', $factura) }}">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Anular factura {{ $factura->numero }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="small text-muted">Al anular, el stock de los artículos no devueltos se repone automáticamente. Esta acción no se puede deshacer.</p>
                <label for="motivo" class="form-label required">Motivo de la anulación</label>
                <input type="text" name="motivo" id="motivo" class="form-control" required minlength="5" maxlength="100">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-danger">Anular factura</button>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection
