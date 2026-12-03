@extends('layouts.app')
@section('title', 'Editar rol')

@section('content')
<x-page-header titulo="Permisos del rol {{ $rol->name }}" icono="bi-shield-lock" :migas="['Roles y permisos' => route('roles.index'), $rol->name => null]" />

<form method="POST" action="{{ route('roles.update', $rol) }}">
    @csrf
    @method('PUT')
    <div class="row g-3">
        @foreach ($grupos as $modulo => $permisos)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-header">{{ $modulo }}</div>
                    <div class="card-body">
                        @foreach ($permisos as $permiso)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permisos[]" value="{{ $permiso }}" id="p_{{ $loop->parent->index }}_{{ $loop->index }}"
                                       @checked($rol->permissions->contains('name', $permiso))>
                                <label class="form-check-label" for="p_{{ $loop->parent->index }}_{{ $loop->index }}"><code>{{ $permiso }}</code></label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar permisos</button>
        <a href="{{ route('roles.index') }}" class="btn btn-light">Cancelar</a>
    </div>
</form>
@endsection
