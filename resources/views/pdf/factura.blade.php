<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Factura {{ $factura->numero }}</title>@include('pdf._estilos')</head>
<body>
@php
    $empresa = config('facturacion.empresa');
    $logo = 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('img/logo-dsi.png')));
@endphp
<table class="encabezado" style="margin-bottom: 14px">
    <tr>
        <td style="width: 70px"><img src="{{ $logo }}" width="60"></td>
        <td>
            <h1>{{ $empresa['razon_social'] }}</h1>
            <div class="muted">{{ $empresa['direccion'] }}<br>Tel. {{ $empresa['telefono'] }}</div>
        </td>
        <td style="width: 200px">
            <div class="caja">
                <strong>RUC {{ $empresa['ruc'] }}</strong><br>
                <span style="font-size: 13px; font-weight: bold; color: #1f3a8a">FACTURA</span><br>
                <strong>{{ $factura->numero }}</strong>
            </div>
        </td>
    </tr>
</table>

@if ($factura->anulada)
    <div style="background:#fee2e2;color:#b91c1c;padding:6px;text-align:center;font-weight:bold;margin-bottom:10px">DOCUMENTO ANULADO</div>
@endif

<table style="margin-bottom: 12px; border: 1px solid #e2e8f0">
    <tr>
        <td style="padding: 6px"><span class="muted">Cliente:</span> <strong>{{ $factura->cliente->nombre_completo }}</strong></td>
        <td style="padding: 6px"><span class="muted">{{ $factura->cliente->tipoDocumento->abreviatura }}:</span> {{ $factura->cliente->numero_documento }}</td>
    </tr>
    <tr>
        <td style="padding: 6px"><span class="muted">Dirección:</span> {{ $factura->cliente->direccion ?? '—' }} - {{ $factura->cliente->ciudad->nombre }}</td>
        <td style="padding: 6px"><span class="muted">Fecha de emisión:</span> {{ $factura->fecha_facturacion->format('d/m/Y H:i') }}</td>
    </tr>
    <tr>
        <td style="padding: 6px"><span class="muted">Vendedor:</span> {{ $factura->empleado->name }}</td>
        <td style="padding: 6px"><span class="muted">Forma de pago:</span> {{ $factura->formaPago->descripcion }}</td>
    </tr>
</table>

<table class="tabla">
    <thead><tr><th style="width:25px">#</th><th style="width:70px">Código</th><th>Descripción</th><th class="r">Cant.</th><th class="r">P. unit.</th><th class="r">Importe</th></tr></thead>
    <tbody>
    @foreach ($factura->detalles as $i => $d)
        <tr>
            <td>{{ $i + 1 }}</td><td>{{ $d->articulo->codigo }}</td><td>{{ $d->articulo->descripcion }}</td>
            <td class="r">{{ $d->cantidad }}</td><td class="r">{{ number_format($d->precio_unitario, 2) }}</td><td class="r">{{ number_format($d->subtotal, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<table style="margin-top: 10px">
    <tr>
        <td style="width: 60%; vertical-align: top" class="muted">
            @if ($factura->observacion)<strong>Observación:</strong> {{ $factura->observacion }}<br>@endif
            Comprobante interno generado por el Sistema de Facturación y Control de Inventarios.<br>
            No válido como comprobante electrónico ante SUNAT.
        </td>
        <td>
            <table class="tabla">
                <tr><td>Op. gravada</td><td class="r">S/ {{ number_format($factura->subtotal, 2) }}</td></tr>
                <tr><td>IGV ({{ config('facturacion.igv') * 100 }}%)</td><td class="r">S/ {{ number_format($factura->igv, 2) }}</td></tr>
                <tr class="total"><td>IMPORTE TOTAL</td><td class="r">S/ {{ number_format($factura->total, 2) }}</td></tr>
            </table>
        </td>
    </tr>
</table>

<div class="pie">Generado el {{ now()->format('d/m/Y H:i') }} · IESTP "Pedro P. Díaz" — Desarrollo Web Integrado</div>
</body>
</html>
