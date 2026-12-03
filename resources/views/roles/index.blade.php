@extends('layouts.app')
@section('title', 'Roles y permisos')

@section('content')
<x-page-header titulo="Roles y permisos" icono="bi-shield-lock" :migas="['Roles y permisos' => null]" />

<div class="row g-3 mb-3">
    @foreach ($roles as $rol)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="mb-1"><i class="bi bi-person-badge text-primary me-1"></i>{{ $rol->name }}</h5>
                            <p class="text-muted small mb-0">{{ $rol->users_count }} usuario(s) · {{ $rol->permissions->count() }} permisos</p>
                        </div>
                        @if ($rol->name !== 'Administrador')
                            <a href="{{ route('roles.edit', $rol) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Editar</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header">Matriz de permisos por rol</div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr><th>Módulo</th><th>Permiso</th>@foreach ($roles as $rol)<th class="text-center">{{ $rol->name }}</th>@endforeach</tr>
            </thead>
            <tbody>
            @foreach ($grupos as $modulo => $permisos)
                @foreach ($permisos as $i => $permiso)
                    <tr>
                        @if ($i === 0)<td rowspan="{{ count($permisos) }}" class="fw-semibold">{{ $modulo }}</td>@endif
                        <td><code>{{ $permiso }}</code></td>
                        @foreach ($roles as $rol)
                            <td class="text-center">
                                @if ($rol->permissions->contains('name', $permiso))
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                @else
                                    <i class="bi bi-dash text-muted"></i>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
