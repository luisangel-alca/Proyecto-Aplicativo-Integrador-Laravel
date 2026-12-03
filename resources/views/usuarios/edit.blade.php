@extends('layouts.app')
@section('title', 'Editar usuario')

@section('content')
<x-page-header titulo="Editar usuario" icono="bi-pencil-square" :migas="['Usuarios' => route('usuarios.index'), 'Editar' => null]" />

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
            @csrf
            @method('PUT')
            @include('usuarios._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
