@extends('layouts.app')
@section('title', 'Registrar devolución')

@section('content')
<x-page-header titulo="Devolución — Factura {{ $factura->numero }}" icono="bi-arrow-counterclockwise"
               :migas="['Facturas' => route('facturas.index'), $factura->numero => route('facturas.show', $factura), 'Devolución' => null]" />

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <p class="mb-3"><strong>Cliente:</strong> {{ $factura->cliente->nombre_completo }} · <strong>Fecha:</strong> {{ $factura->fecha_facturacion->format('d/m/Y') }}</p>
                <form method="POST" action="{{ route('devoluciones.store', $factura) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="detalle_factura_id" class="form-label required">Artículo a devolver</label>
                            <select name="detalle_factura_id" id="detalle_factura_id" class="form-select @error('detalle_factura_id') is-invalid @enderror" required>
                                <option value="">Seleccione...</option>
                                @foreach ($factura->detalles as $d)
                                    <option value="{{ $d->id }}" @selected(old('detalle_factura_id') == $d->id) @disabled($d->cantidad_disponible === 0)>
                                        {{ $d->articulo->descripcion }} — vendido: {{ $d->cantidad }}, puede devolver: {{ $d->cantidad_disponible }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <x-campo name="cantidad" label="Cantidad a devolver" type="number" min="1" required col="col-md-4" />
                        <x-campo name="motivo" label="Motivo" required col="col-md-8" placeholder="Ej.: Producto en mal estado" />
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button class="btn btn-warning"><i class="bi bi-arrow-counterclockwise me-1"></i>Registrar devolución</button>
                        <a href="{{ route('facturas.show', $factura) }}" class="btn btn-light">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> Reglas de la devolución</div>
            <div class="card-body small">
                <ul class="mb-0 ps-3">
                    <li>No se puede devolver más de lo vendido (descontando devoluciones anteriores).</li>
                    <li>La mercadería devuelta regresa automáticamente al stock y queda en el kardex.</li>
                    <li>El monto a devolver se calcula con el precio de la factura más IGV.</li>
                    <li>No se permiten devoluciones sobre facturas anuladas.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
