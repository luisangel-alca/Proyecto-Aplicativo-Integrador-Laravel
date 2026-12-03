@extends('layouts.app')
@section('title', $cliente->nombre_completo)

@section('content')
<x-page-header :titulo="$cliente->nombre_completo" icono="bi-person" :migas="['Clientes' => route('clientes.index'), 'Detalle' => null]">
    @can('facturas.crear')
        <a href="{{ route('facturas.create', ['cliente_id' => $cliente->id]) }}" class="btn btn-primary"><i class="bi bi-cart-plus me-1"></i>Facturar a este cliente</a>
    @endcan
    @can('clientes.editar')
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Editar</a>
    @endcan
</x-page-header>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Datos del cliente</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><small class="text-muted d-block">Documento</small>{{ $cliente->tipoDocumento->abreviatura }} {{ $cliente->numero_documento }}</li>
                <li class="list-group-item"><small class="text-muted d-block">Dirección</small>{{ $cliente->direccion ?? '—' }}</li>
                <li class="list-group-item"><small class="text-muted d-block">Ciudad</small>{{ $cliente->ciudad->nombre }}</li>
                <li class="list-group-item"><small class="text-muted d-block">Teléfono</small>{{ $cliente->telefono ?? '—' }}</li>
                <li class="list-group-item"><small class="text-muted d-block">Correo</small>{{ $cliente->email ?? '—' }}</li>
            </ul>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Historial de compras</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>N.º</th><th>Fecha</th><th>Forma de pago</th><th>Estado</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                    @forelse ($facturas as $f)
                        <tr>
                            <td>@can('view', $f)<a href="{{ route('facturas.show', $f) }}">{{ $f->numero }}</a>@else {{ $f->numero }} @endcan</td>
                            <td>{{ $f->fecha_facturacion->format('d/m/Y H:i') }}</td>
                            <td>{{ $f->formaPago->descripcion }}</td>
                            <td>@include('facturas._estado', ['factura' => $f])</td>
                            <td class="text-end fw-semibold">S/ {{ number_format($f->total, 2) }}</td>
                        </tr>
                    @empty
                        <x-vacio colspan="5" mensaje="El cliente aún no tiene compras." />
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($facturas->hasPages())<div class="card-footer bg-white">{{ $facturas->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
