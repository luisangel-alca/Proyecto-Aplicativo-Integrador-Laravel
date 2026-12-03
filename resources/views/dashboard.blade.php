@extends('layouts.app')
@section('title', 'Panel principal')

@section('content')
<x-page-header titulo="Panel principal" icono="bi-speedometer2">
    @can('facturas.crear')
        <a href="{{ route('facturas.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus me-1"></i>Nueva venta</a>
    @endcan
</x-page-header>

<p class="text-muted mb-4">Hola, <strong>{{ auth()->user()->name }}</strong>. Este es el resumen de la operación{{ auth()->user()->can('facturas.ver') && ! auth()->user()->can('facturas.ver-todas') ? ' (solo sus ventas)' : '' }}.</p>

<div class="row g-3 mb-4">
    @can('facturas.ver')
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="icon bg-soft-success"><i class="bi bi-cash-coin"></i></div>
            <div><div class="value">S/ {{ number_format($ventasHoy, 2) }}</div><div class="label">Ventas de hoy ({{ $facturasHoy }} facturas)</div></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="icon bg-soft-primary"><i class="bi bi-graph-up-arrow"></i></div>
            <div><div class="value">S/ {{ number_format($ventasMes, 2) }}</div><div class="label">Ventas del mes</div></div>
        </div>
    </div>
    @endcan
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="icon bg-soft-info"><i class="bi bi-people"></i></div>
            <div><div class="value">{{ $totalClientes }}</div><div class="label">Clientes registrados</div></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="icon bg-soft-warning"><i class="bi bi-box-seam"></i></div>
            <div><div class="value">{{ $totalArticulos }}</div><div class="label">Artículos ({{ $stockBajo->count() }} con stock bajo)</div></div>
        </div>
    </div>
</div>

<div class="row g-3">
    @can('facturas.ver')
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-bar-chart me-1"></i> Ventas de los últimos 7 días (S/)</div>
            <div class="card-body"><canvas id="graficoVentas" height="110"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-trophy me-1"></i> Artículos más vendidos</div>
            <ul class="list-group list-group-flush">
                @forelse ($masVendidos as $i => $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><span class="badge bg-soft-primary me-2">{{ $i + 1 }}</span>{{ $item->descripcion }}</span>
                        <strong>{{ $item->unidades }}</strong>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Aún no hay ventas.</li>
                @endforelse
            </ul>
        </div>
    </div>
    @endcan

    <div class="{{ auth()->user()->can('facturas.ver') ? 'col-lg-6' : 'col-12' }}">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-exclamation-triangle text-warning me-1"></i> Artículos con stock bajo</span>
                @can('inventario.actualizar')<a href="{{ route('inventario.create') }}" class="small">Actualizar stock</a>@endcan
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead><tr><th>Artículo</th><th>Tipo</th><th class="text-end">Stock</th><th class="text-end">Mínimo</th></tr></thead>
                    <tbody>
                    @forelse ($stockBajo as $a)
                        <tr>
                            <td>{{ $a->descripcion }}</td>
                            <td class="text-muted">{{ $a->tipoArticulo->descripcion }}</td>
                            <td class="text-end"><span class="badge {{ $a->stock == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $a->stock }}</span></td>
                            <td class="text-end">{{ $a->stock_minimo }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted text-center py-3">Todo el inventario está sobre el mínimo.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @can('facturas.ver')
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-receipt me-1"></i> Últimas facturas</span>
                <a href="{{ route('facturas.index') }}" class="small">Ver todas</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead><tr><th>N.º</th><th>Cliente</th><th>Fecha</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                    @forelse ($ultimasFacturas as $f)
                        <tr>
                            <td class="text-nowrap"><a href="{{ route('facturas.show', $f) }}">{{ $f->numero }}</a></td>
                            <td>{{ $f->cliente->nombre_completo }}</td>
                            <td class="text-muted text-nowrap">{{ $f->fecha_facturacion->format('d/m H:i') }}</td>
                            <td class="text-end fw-semibold text-nowrap">S/ {{ number_format($f->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted text-center py-3">Sin facturas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endcan
</div>
@endsection

@push('scripts')
@can('facturas.ver')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script>
    const datos = @json($ventasSemana);
    new Chart(document.getElementById('graficoVentas'), {
        type: 'bar',
        data: {
            labels: datos.map(d => d.dia),
            datasets: [{ label: 'Ventas S/', data: datos.map(d => d.total), backgroundColor: '#1f3a8a', borderRadius: 6, maxBarThickness: 42 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#eef2f7' } }, x: { grid: { display: false } } } }
    });
</script>
@endcan
@endpush
