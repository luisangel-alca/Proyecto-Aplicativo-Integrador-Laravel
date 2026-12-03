@extends('layouts.app')
@section('title', 'Editar cliente')

@section('content')
<x-page-header titulo="Editar cliente" icono="bi-pencil-square" :migas="['Clientes' => route('clientes.index'), 'Editar' => null]" />

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('clientes.update', $cliente) }}">
            @csrf
            @method('PUT')
            @include('clientes._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar cambios</button>
                <a href="{{ route('clientes.index') }}" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
