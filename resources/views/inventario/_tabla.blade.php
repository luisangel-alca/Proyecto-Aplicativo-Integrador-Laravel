@php $mostrarArticulo ??= true; @endphp
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Fecha</th>
                @if ($mostrarArticulo)<th>Artículo</th>@endif
                <th>Tipo</th><th class="text-end">Cantidad</th><th class="text-end">Stock ant.</th><th class="text-end">Stock nuevo</th>
                <th>Motivo / referencia</th><th>Usuario</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($movimientos as $m)
            @php
                $color = ['entrada' => 'success', 'devolucion' => 'info', 'anulacion' => 'info', 'venta' => 'primary', 'salida' => 'danger', 'ajuste' => 'warning'][$m->tipo] ?? 'secondary';
            @endphp
            <tr>
                <td class="text-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                @if ($mostrarArticulo)
                    <td><a href="{{ route('inventario.kardex', $m->articulo_id) }}">{{ $m->articulo->descripcion }}</a></td>
                @endif
                <td><span class="badge bg-soft-{{ $color }}">{{ \App\Models\MovimientoInventario::TIPOS[$m->tipo] ?? $m->tipo }}</span></td>
                <td class="text-end fw-semibold {{ $m->cantidad < 0 ? 'text-danger' : 'text-success' }}">{{ $m->cantidad > 0 ? '+' : '' }}{{ $m->cantidad }}</td>
                <td class="text-end">{{ $m->stock_anterior }}</td>
                <td class="text-end fw-semibold">{{ $m->stock_nuevo }}</td>
                <td>{{ $m->motivo }} @if ($m->referencia)<span class="text-muted small">({{ $m->referencia }})</span>@endif</td>
                <td class="text-muted small">{{ $m->usuario->name }}</td>
            </tr>
        @empty
            <x-vacio colspan="8" mensaje="Sin movimientos registrados." />
        @endforelse
        </tbody>
    </table>
</div>
