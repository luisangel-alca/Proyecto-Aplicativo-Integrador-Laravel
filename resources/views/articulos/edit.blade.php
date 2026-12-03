@extends('layouts.app')
@section('title', 'Editar artículo')

@section('content')
<x-page-header titulo="Editar artículo" icono="bi-pencil-square" :migas="['Artículos' => route('articulos.index'), 'Editar' => null]" />

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('articulos.update', $articulo) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('articulos._form')
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
                <a href="{{ route('articulos.index') }}" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
