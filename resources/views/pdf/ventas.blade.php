<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Reporte de ventas</title>@include('pdf._estilos')</head>
<body>
@php
    $empresa = config('facturacion.empresa');
    $logo = 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('img/logo-dsi.png')));
@endphp
<table class="encabezado" style="margin-bottom: 12px">
    <tr>
        <td style="width: 60px"><img src="{{ $logo }}" width="50"></td>
        <td><h1>Reporte de ventas</h1><div class="muted">{{ $empresa['razon_social'] }} · RUC {{ $empresa['ruc'] }}</div></td>
        <td class="r muted">
            Periodo: {{ \Illuminate\Support\Carbon::parse($filtros['desde'])->format('d/m/Y') }} al {{ \Illuminate\Support\Carbon::parse($filtros['hasta'])->format('d/m/Y') }}<br>
            @if ($cliente)Cliente: {{ $cliente->nombre_completo }}<br>@endif
            Emitido por: {{ auth()->user()->name }}
        </td>
    </tr>
</table>

<table class="tabla">
    <thead><tr><th>N.º factura</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Forma de pago</th><th class="r">Subtotal</th><th class="r">IGV</th><th class="r">Total</th></tr></thead>
    <tbody>
    @forelse ($facturas as $f)
        <tr>
            <td>{{ $f->numero }}</td><td>{{ $f->fecha_facturacion->format('d/m/Y H:i') }}</td><td>{{ $f->cliente->nombre_completo }}</td>
            <td>{{ $f->empleado->name }}</td><td>{{ $f->formaPago->descripcion }}</td>
            <td class="r">{{ number_format($f->subtotal, 2) }}</td><td class="r">{{ number_format($f->igv, 2) }}</td><td class="r">{{ number_format($f->total, 2) }}</td>
        </tr>
    @empty
        <tr><td colspan="8" class="c muted">No hay ventas en el periodo.</td></tr>
    @endforelse
        <tr class="total">
            <td colspan="5">TOTALES ({{ $resumen['cantidad'] }} facturas)</td>
            <td class="r">{{ number_format($resumen['subtotal'], 2) }}</td><td class="r">{{ number_format($resumen['igv'], 2) }}</td><td class="r">S/ {{ number_format($resumen['total'], 2) }}</td>
        </tr>
    </tbody>
</table>
<div class="pie">Generado el {{ now()->format('d/m/Y H:i') }} · Sistema de Facturación y Control de Inventarios</div>
</body>
</html>
