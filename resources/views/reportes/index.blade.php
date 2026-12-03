@extends('layouts.app')
@section('title', 'Consultas y reportes')

@section('content')
<x-page-header titulo="Consultas y reportes" icono="bi-bar-chart-line" :migas="['Consultas' => null]" />

<div class="row g-3">
    @php
        $reportes = [
            ['reportes.ventas', 'reportes.ventas', 'bi-cash-stack', 'primary', 'Ventas por fechas y cliente', 'Facturas emitidas en un rango de fechas, filtradas por cliente, con totales de subtotal, IGV y total. Exportable a PDF y Excel.'],
            ['reportes.ventas', 'reportes.mas-vendidos', 'bi-trophy', 'warning', 'Artículos más vendidos', 'Ranking de los artículos con más unidades vendidas en un periodo, descontando devoluciones.'],
            ['reportes.inventario', 'reportes.inventario', 'bi-clipboard-data', 'success', 'Inventario valorizado', 'Stock actual de cada artículo, valorizado a precio de costo y de venta, con alerta de stock bajo. Exportable a PDF y Excel.'],
            ['inventario.ver', 'inventario.index', 'bi-journal-text', 'info', 'Movimientos de stock (kardex)', 'Historial de entradas, salidas, ajustes, ventas y devoluciones de cada artículo.'],
        ];
    @endphp
    @foreach ($reportes as [$permiso, $ruta, $icono, $color, $titulo, $texto])
        @can($permiso)
            <div class="col-md-6">
                <a href="{{ route($ruta) }}" class="card h-100 text-decoration-none text-body">
                    <div class="card-body d-flex gap-3">
                        <div class="stat-card p-0"><div class="icon bg-soft-{{ $color }}"><i class="bi {{ $icono }}"></i></div></div>
                        <div><h5 class="mb-1">{{ $titulo }}</h5><p class="text-muted mb-0 small">{{ $texto }}</p></div>
                    </div>
                </a>
            </div>
        @endcan
    @endforeach
</div>
@endsection
