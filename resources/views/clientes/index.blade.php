@extends('layouts.app')
@section('title', 'Clientes')

@section('content')
<x-page-header titulo="Clientes" icono="bi-people" :migas="['Clientes' => null]">
    @can('reportes.exportar')
        <a href="{{ route('clientes.exportar') }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
    @endcan
    @can('clientes.crear')
        <a href="{{ route('clientes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo cliente</a>
    @endcan
</x-page-header>

<div class="card">
    <div class="card-body border-bottom">
        <x-buscador placeholder="Buscar por documento, nombres o apellidos" />
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Documento</th><th>Cliente</th><th>Ciudad</th><th>Teléfono</th><th>Correo</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse ($clientes as $cliente)
                <tr>
                    <td><span class="badge bg-soft-primary">{{ $cliente->tipoDocumento->abreviatura }}</span> {{ $cliente->numero_documento }}</td>
                    <td class="fw-semibold">{{ $cliente->nombre_completo }}</td>
                    <td>{{ $cliente->ciudad->nombre }}</td>
                    <td>{{ $cliente->telefono ?? '—' }}</td>
                    <td>{{ $cliente->email ?? '—' }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Ver"><i class="bi bi-eye"></i></a>
                        @can('clientes.editar')
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="bi bi-pencil"></i></a>
                        @endcan
                        @can('clientes.eliminar')
                            <x-boton-eliminar :action="route('clientes.destroy', $cliente)" mensaje="¿Eliminar al cliente {{ $cliente->nombre_completo }}?" />
                        @endcan
                    </td>
                </tr>
            @empty
                <x-vacio colspan="6" />
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($clientes->hasPages())
        <div class="card-footer bg-white">{{ $clientes->links() }}</div>
    @endif
</div>
@endsection
