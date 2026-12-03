@extends('layouts.app')
@section('title', 'Nuevo cliente')

@section('content')
<x-page-header titulo="Registrar cliente" icono="bi-person-plus" :migas="['Clientes' => route('clientes.index'), 'Nuevo' => null]" />

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('clientes.store') }}">
            @csrf
            <input type="hidden" name="volver" value="{{ request('volver') }}">
            @include('clientes._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
                <a href="{{ request('volver') === 'factura' ? route('facturas.create') : route('clientes.index') }}" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
