@extends('layouts.app')
@section('title', 'Editar proveedor')

@section('content')
<x-page-header titulo="Editar proveedor" icono="bi-pencil-square" :migas="['Proveedores' => route('proveedores.index'), 'Editar' => null]" />

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('proveedores.update', $proveedor) }}">
            @csrf
            @method('PUT')
            @include('proveedores._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
                <a href="{{ route('proveedores.index') }}" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
