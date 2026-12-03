@extends('layouts.app')
@section('title', 'Registrar proveedor')

@section('content')
<x-page-header titulo="Registrar proveedor" icono="bi-plus-circle" :migas="['Proveedores' => route('proveedores.index'), 'Nuevo' => null]" />

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('proveedores.store') }}">
            @csrf

            @include('proveedores._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
                <a href="{{ route('proveedores.index') }}" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
