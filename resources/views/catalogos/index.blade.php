@extends('layouts.app')
@section('title', $config['titulo'])

@section('content')
<x-page-header :titulo="'Catálogos: '.$config['titulo']" icono="bi-list-ul" :migas="['Catálogos' => null]" />

<ul class="nav nav-pills mb-3 gap-1">
    @foreach ($catalogos as $clave => $c)
        <li class="nav-item">
            <a class="nav-link {{ $clave === $catalogo ? 'active' : 'bg-white' }}" href="{{ route('catalogos.index', $clave) }}"><i class="bi {{ $c['icono'] }} me-1"></i>{{ $c['titulo'] }}</a>
        </li>
    @endforeach
</ul>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">{{ $editar ? 'Editar registro' : 'Nuevo registro' }}</div>
            <div class="card-body">
                <form method="POST" action="{{ $editar ? route('catalogos.update', [$catalogo, $editar->id]) : route('catalogos.store', $catalogo) }}">
                    @csrf
                    @if ($editar) @method('PUT') @endif
                    <div class="row g-3">
                        @foreach ($config['campos'] as $campo => $etiqueta)
                            <x-campo :name="$campo" :label="$etiqueta" :value="$editar?->{$campo}" :type="$campo === 'longitud' ? 'number' : 'text'"
                                     :required="$campo !== 'longitud'" col="col-12" />
                        @endforeach
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-primary"><i class="bi bi-save me-1"></i>{{ $editar ? 'Actualizar' : 'Agregar' }}</button>
                        @if ($editar)<a href="{{ route('catalogos.index', $catalogo) }}" class="btn btn-light">Cancelar</a>@endif
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            @foreach ($config['campos'] as $etiqueta)<th>{{ $etiqueta }}</th>@endforeach
                            <th class="text-center">En uso</th><th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($registros as $r)
                        <tr @class(['table-primary' => $editar?->id === $r->id])>
                            @foreach ($config['campos'] as $campo => $etiqueta)<td>{{ $r->{$campo} ?? '—' }}</td>@endforeach
                            <td class="text-center"><span class="badge text-bg-light border">{{ $r->{$config['relacion'].'_count'} }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('catalogos.index', [$catalogo, 'editar' => $r->id]) }}" class="btn btn-sm btn-outline-primary btn-icon"><i class="bi bi-pencil"></i></a>
                                <x-boton-eliminar :action="route('catalogos.destroy', [$catalogo, $r->id])" />
                            </td>
                        </tr>
                    @empty
                        <x-vacio colspan="5" />
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
