@extends('layouts.app')
@section('title', 'Artículos más vendidos')

@section('content')
<x-page-header titulo="Artículos más vendidos" icono="bi-trophy" :migas="['Consultas' => route('reportes.index'), 'Más vendidos' => null]" />

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label small">Desde</label><input type="date" name="desde" class="form-control" value="{{ $desde }}"></div>
            <div class="col-md-4"><label class="form-label small">Hasta</label><input type="date" name="hasta" class="form-control" value="{{ $hasta }}"></div>
            <div class="col-md-4"><button class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Consultar</button></div>
        </form>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>#</th><th>Código</th><th>Artículo</th><th class="text-end">Unidades</th><th class="text-end">Importe (sin IGV)</th></tr></thead>
                    <tbody>
                    @forelse ($ranking as $i => $r)
                        <tr>
                            <td><span class="badge {{ $i < 3 ? 'bg-warning text-dark' : 'bg-soft-primary' }}">{{ $i + 1 }}</span></td>
                            <td>{{ $r->codigo }}</td>
                            <td>{{ $r->descripcion }}</td>
                            <td class="text-end fw-semibold">{{ $r->unidades }}</td>
                            <td class="text-end">S/ {{ number_format($r->importe, 2) }}</td>
                        </tr>
                    @empty
                        <x-vacio colspan="5" mensaje="Sin ventas en el periodo." />
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-body"><canvas id="grafico" height="220"></canvas></div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script>
    const datos = @json($ranking);
    new Chart(document.getElementById('grafico'), {
        type: 'bar',
        data: { labels: datos.map(d => d.descripcion), datasets: [{ label: 'Unidades', data: datos.map(d => d.unidades), backgroundColor: '#1f3a8a', borderRadius: 4 }] },
        options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } }
    });
</script>
@endpush
