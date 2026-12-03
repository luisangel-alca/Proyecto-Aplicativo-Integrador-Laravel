@extends('layouts.app')
@section('title', 'Mi perfil')

@section('content')
<x-page-header titulo="Mi perfil" icono="bi-person-gear" :migas="['Mi perfil' => null]" />

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body text-center py-4">
                <span class="avatar mb-3" style="width:72px;height:72px;font-size:1.8rem">{{ mb_substr($usuario->name, 0, 1) }}</span>
                <h5 class="mb-1">{{ $usuario->name }}</h5>
                <p class="text-muted mb-2">{{ $usuario->email }}</p>
                <span class="badge bg-soft-primary fs-6">{{ $usuario->rol }}</span>
            </div>
            <div class="card-footer bg-white small">
                <strong>Permisos asignados:</strong>
                <div class="mt-2 d-flex flex-wrap gap-1">
                    @foreach ($usuario->getAllPermissions()->sortBy('name') as $permiso)
                        <span class="badge text-bg-light border">{{ $permiso->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-key me-1"></i> Cambiar contraseña</div>
            <div class="card-body">
                <form method="POST" action="{{ route('perfil.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <x-campo name="password_actual" label="Contraseña actual" type="password" required col="col-12" />
                        <x-campo name="password" label="Nueva contraseña" type="password" required ayuda="Mínimo 8 caracteres, con letras y números." />
                        <x-campo name="password_confirmation" label="Confirmar nueva contraseña" type="password" required />
                    </div>
                    <button class="btn btn-primary mt-4"><i class="bi bi-save me-1"></i>Actualizar contraseña</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
