@extends('layouts.app')
@section('title', 'Proveedores')

@section('content')
<x-page-header titulo="Proveedores" icono="bi-truck" :migas="['Proveedores' => null]">
    @can('reportes.exportar')
        <a href="{{ route('proveedores.exportar') }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
    @endcan
    @can('proveedores.crear')
        <a href="{{ route('proveedores.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo proveedor</a>
    @endcan
</x-page-header>

<div class="card">
    <div class="card-body border-bottom">
        <x-buscador placeholder="Buscar por RUC, razón social o nombre comercial" />
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Documento</th><th>Nombre comercial</th><th>Razón social / contacto</th><th>Ciudad</th><th>Teléfono</th><th class="text-center">Artículos</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse ($proveedores as $proveedor)
                <tr>
                    <td><span class="badge bg-soft-primary">{{ $proveedor->tipoDocumento->abreviatura }}</span> {{ $proveedor->numero_documento }}</td>
                    <td class="fw-semibold">{{ $proveedor->nombre_comercial }}</td>
                    <td>{{ trim($proveedor->nombres.' '.$proveedor->apellidos) }}</td>
                    <td>{{ $proveedor->ciudad->nombre }}</td>
                    <td>{{ $proveedor->telefono ?? '—' }}</td>
                    <td class="text-center"><span class="badge text-bg-light border">{{ $proveedor->articulos_count }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('proveedores.show', $proveedor) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Ver"><i class="bi bi-eye"></i></a>
                        @can('proveedores.editar')
                            <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="bi bi-pencil"></i></a>
                        @endcan
                        @can('proveedores.eliminar')
                            <x-boton-eliminar :action="route('proveedores.destroy', $proveedor)" mensaje="¿Eliminar al proveedor {{ $proveedor->nombre_comercial }}?" />
                        @endcan
                    </td>
                </tr>
            @empty
                <x-vacio colspan="7" />
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($proveedores->hasPages())
        <div class="card-footer bg-white">{{ $proveedores->links() }}</div>
    @endif
</div>
@endsection
