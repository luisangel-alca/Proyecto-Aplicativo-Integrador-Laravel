<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Inventario valorizado</title>@include('pdf._estilos')</head>
<body>
@php
    $empresa = config('facturacion.empresa');
    $logo = 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('img/logo-dsi.png')));
@endphp
<table class="encabezado" style="margin-bottom: 12px">
    <tr>
        <td style="width: 60px"><img src="{{ $logo }}" width="50"></td>
        <td><h1>Inventario valorizado</h1><div class="muted">{{ $empresa['razon_social'] }} · RUC {{ $empresa['ruc'] }}</div></td>
        <td class="r muted">Fecha de corte: {{ now()->format('d/m/Y H:i') }}<br>Emitido por: {{ auth()->user()->name }}</td>
    </tr>
</table>

<table class="tabla">
    <thead><tr><th>Código</th><th>Artículo</th><th>Tipo</th><th>Proveedor</th><th class="r">Stock</th><th class="r">Mín.</th><th class="r">Costo</th><th class="r">P. venta</th><th class="r">Valor costo</th><th class="r">Valor venta</th></tr></thead>
    <tbody>
    @foreach ($articulos as $a)
        <tr @if ($a->stock_bajo) style="color:#b45309;font-weight:bold" @endif>
            <td>{{ $a->codigo }}</td><td>{{ $a->descripcion }}</td><td>{{ $a->tipoArticulo->descripcion }}</td><td>{{ $a->proveedor->nombre_comercial }}</td>
            <td class="r">{{ $a->stock }}</td><td class="r">{{ $a->stock_minimo }}</td>
            <td class="r">{{ number_format($a->precio_costo, 2) }}</td><td class="r">{{ number_format($a->precio_venta, 2) }}</td>
            <td class="r">{{ number_format($a->stock * $a->precio_costo, 2) }}</td><td class="r">{{ number_format($a->stock * $a->precio_venta, 2) }}</td>
        </tr>
    @endforeach
        <tr class="total">
            <td colspan="4">TOTALES ({{ $articulos->count() }} artículos)</td>
            <td class="r">{{ number_format($totales['unidades']) }}</td><td colspan="3"></td>
            <td class="r">S/ {{ number_format($totales['costo'], 2) }}</td><td class="r">S/ {{ number_format($totales['venta'], 2) }}</td>
        </tr>
    </tbody>
</table>
<p class="muted">Los artículos resaltados se encuentran en o por debajo de su stock mínimo.</p>
<div class="pie">Generado el {{ now()->format('d/m/Y H:i') }} · Sistema de Facturación y Control de Inventarios</div>
</body>
</html>
