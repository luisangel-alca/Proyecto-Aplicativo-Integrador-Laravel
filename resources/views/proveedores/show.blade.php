@extends('layouts.app')
@section('title', $proveedor->nombre_comercial)

@section('content')
<x-page-header :titulo="$proveedor->nombre_comercial" icono="bi-truck" :migas="['Proveedores' => route('proveedores.index'), 'Detalle' => null]">
    @can('proveedores.editar')
        <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Editar</a>
    @endcan
</x-page-header>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Datos del proveedor</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><small class="text-muted d-block">Documento</small>{{ $proveedor->tipoDocumento->abreviatura }} {{ $proveedor->numero_documento }}</li>
                <li class="list-group-item"><small class="text-muted d-block">Razón social / contacto</small>{{ trim($proveedor->nombres.' '.$proveedor->apellidos) }}</li>
                <li class="list-group-item"><small class="text-muted d-block">Dirección</small>{{ $proveedor->direccion ?? '—' }} — {{ $proveedor->ciudad->nombre }}</li>
                <li class="list-group-item"><small class="text-muted d-block">Teléfono</small>{{ $proveedor->telefono ?? '—' }}</li>
                <li class="list-group-item"><small class="text-muted d-block">Correo</small>{{ $proveedor->email ?? '—' }}</li>
            </ul>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Artículos que abastece ({{ $proveedor->articulos->count() }})</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Código</th><th>Descripción</th><th>Tipo</th><th class="text-end">Stock</th></tr></thead>
                    <tbody>
                    @forelse ($proveedor->articulos as $a)
                        <tr>
                            <td>{{ $a->codigo }}</td>
                            <td><a href="{{ route('articulos.show', $a) }}">{{ $a->descripcion }}</a></td>
                            <td>{{ $a->tipoArticulo->descripcion }}</td>
                            <td class="text-end">{{ $a->stock }}</td>
                        </tr>
                    @empty
                        <x-vacio colspan="4" mensaje="Sin artículos asociados." />
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
