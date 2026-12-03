@extends('layouts.app')
@section('title', 'Usuarios')

@section('content')
<x-page-header titulo="Usuarios del sistema" icono="bi-person-badge" :migas="['Usuarios' => null]">
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo usuario</a>
</x-page-header>

<div class="card">
    <div class="card-body border-bottom"><x-buscador placeholder="Buscar por nombre o correo" /></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Registrado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            @forelse ($usuarios as $u)
                <tr>
                    <td><span class="avatar me-2" style="width:30px;height:30px;font-size:.8rem">{{ mb_substr($u->name, 0, 1) }}</span>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge bg-soft-primary">{{ $u->rol }}</span></td>
                    <td>{!! $u->activo ? '<span class="badge bg-soft-success">Activo</span>' : '<span class="badge bg-soft-danger">Inactivo</span>' !!}</td>
                    <td class="text-muted small">{{ $u->created_at->format('d/m/Y') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('usuarios.edit', $u) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar"><i class="bi bi-pencil"></i></a>
                        @unless ($u->is(auth()->user()))
                            <form method="POST" action="{{ route('usuarios.destroy', $u) }}" class="d-inline" data-confirm="¿{{ $u->activo ? 'Desactivar' : 'Activar' }} a {{ $u->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm {{ $u->activo ? 'btn-outline-danger' : 'btn-outline-success' }} btn-icon" title="{{ $u->activo ? 'Desactivar' : 'Activar' }}">
                                    <i class="bi {{ $u->activo ? 'bi-person-x' : 'bi-person-check' }}"></i>
                                </button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <x-vacio colspan="6" />
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($usuarios->hasPages())<div class="card-footer bg-white">{{ $usuarios->links() }}</div>@endif
</div>
@endsection
