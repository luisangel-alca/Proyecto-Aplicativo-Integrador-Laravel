@extends('layouts.app')
@section('title', 'Registrar artículo')

@section('content')
<x-page-header titulo="Registrar artículo" icono="bi-plus-circle" :migas="['Artículos' => route('articulos.index'), 'Nuevo' => null]" />

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('articulos.store') }}" enctype="multipart/form-data">
            @csrf

            @include('articulos._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
                <a href="{{ route('articulos.index') }}" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
