@extends('layouts.app')
@section('title', 'Realizar venta')

@php
    // Si la validación falla, se reconstruyen las líneas ingresadas.
    $itemsPrevios = collect(old('items', []))->map(function ($item) {
        $a = \App\Models\Articulo::find($item['articulo_id'] ?? null);
        return $a ? ['id' => $a->id, 'codigo' => $a->codigo, 'descripcion' => $a->descripcion,
                     'precio_venta' => (float) $a->precio_venta, 'stock' => $a->stock, 'cantidad' => (int) ($item['cantidad'] ?? 1)] : null;
    })->filter()->values();
    $clientePrevio = old('cliente_id') ? \App\Models\Cliente::with('tipoDocumento')->find(old('cliente_id')) : $cliente;
@endphp

@section('content')
<x-page-header titulo="Realizar venta (facturar)" icono="bi-cart-plus" :migas="['Facturas' => route('facturas.index'), 'Nueva' => null]" />

<form method="POST" action="{{ route('facturas.store') }}" id="formFactura">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            {{-- Cliente --}}
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person me-1"></i> 1. Cliente</span>
                    @can('clientes.crear')
                        <a href="{{ route('clientes.create', ['volver' => 'factura']) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-person-plus me-1"></i>Nuevo cliente</a>
                    @endcan
                </div>
                <div class="card-body">
                    <input type="hidden" name="cliente_id" id="cliente_id" value="{{ $clientePrevio?->id }}">
                    <div id="clienteSeleccionado" class="alert alert-primary d-flex justify-content-between align-items-center mb-0 {{ $clientePrevio ? '' : 'd-none' }}">
                        <div><i class="bi bi-person-check me-2"></i><strong id="clienteNombre">{{ $clientePrevio?->nombre_completo }}</strong>
                            <span class="text-muted ms-2" id="clienteDoc">{{ $clientePrevio ? $clientePrevio->tipoDocumento->abreviatura.' '.$clientePrevio->numero_documento : '' }}</span></div>
                        <button type="button" class="btn btn-sm btn-light" id="cambiarCliente">Cambiar</button>
                    </div>
                    <div class="position-relative {{ $clientePrevio ? 'd-none' : '' }}" id="buscadorCliente">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="buscarCliente" placeholder="Buscar cliente por DNI/RUC o nombre..." autocomplete="off">
                        </div>
                        <div class="list-group buscador-resultados shadow" id="resultadosCliente"></div>
                    </div>
                </div>
            </div>

            {{-- Artículos --}}
            <div class="card">
                <div class="card-header"><i class="bi bi-box-seam me-1"></i> 2. Artículos</div>
                <div class="card-body border-bottom">
                    <div class="position-relative">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                            <input type="text" class="form-control" id="buscarArticulo" placeholder="Buscar artículo por código o descripción para agregarlo..." autocomplete="off">
                        </div>
                        <div class="list-group buscador-resultados shadow" id="resultadosArticulo"></div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Artículo</th><th class="text-end">P. unit.</th><th style="width:120px">Cantidad</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                        <tbody id="detalle">
                            <tr id="filaVacia"><td colspan="5"><div class="empty-state"><i class="bi bi-cart"></i>Aún no se agregaron artículos.</div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Resumen --}}
        <div class="col-lg-4">
            <div class="card position-sticky" style="top: 80px">
                <div class="card-header"><i class="bi bi-calculator me-1"></i> 3. Resumen</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="forma_pago_id" class="form-label required">Forma de pago</label>
                        <select name="forma_pago_id" id="forma_pago_id" class="form-select" required>
                            @foreach ($formasPago as $fp)
                                <option value="{{ $fp->id }}" @selected(old('forma_pago_id') == $fp->id)>{{ $fp->descripcion }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="observacion" class="form-label">Observación</label>
                        <textarea name="observacion" id="observacion" rows="2" class="form-control" maxlength="255">{{ old('observacion') }}</textarea>
                    </div>
                    <table class="w-100 totales-factura">
                        <tr><td>Subtotal</td><td class="text-end" id="tSubtotal">S/ 0.00</td></tr>
                        <tr><td>IGV ({{ $igv * 100 }}%)</td><td class="text-end" id="tIgv">S/ 0.00</td></tr>
                        <tr class="border-top"><td class="total">TOTAL</td><td class="text-end total" id="tTotal">S/ 0.00</td></tr>
                    </table>
                    <button type="submit" class="btn btn-primary w-100 mt-4 py-2" id="btnGuardar" disabled>
                        <i class="bi bi-check2-circle me-1"></i>Emitir factura
                    </button>
                    <p class="small text-muted mt-2 mb-0">El precio y el stock se verifican nuevamente en el servidor al guardar.</p>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(() => {
    const IGV = {{ $igv }};
    const URL_CLIENTES = @json(route('clientes.buscar'));
    const URL_ARTICULOS = @json(route('articulos.buscar'));
    const items = new Map(); // articulo_id => {datos, cantidad}
    const soles = n => 'S/ ' + n.toFixed(2);
    const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ---- Búsqueda con retardo (debounce) ----
    function buscador(input, contenedor, url, pintar) {
        let t;
        input.addEventListener('input', () => {
            clearTimeout(t);
            const q = input.value.trim();
            if (q.length < 2) { contenedor.innerHTML = ''; return; }
            t = setTimeout(async () => {
                const r = await fetch(url + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } });
                const datos = await r.json();
                contenedor.innerHTML = datos.length ? '' : '<div class="list-group-item text-muted small">Sin resultados</div>';
                datos.forEach(d => contenedor.appendChild(pintar(d)));
            }, 250);
        });
        document.addEventListener('click', e => { if (!contenedor.contains(e.target) && e.target !== input) contenedor.innerHTML = ''; });
    }

    // ---- Cliente ----
    const clienteId = document.getElementById('cliente_id');
    buscador(document.getElementById('buscarCliente'), document.getElementById('resultadosCliente'), URL_CLIENTES, c => {
        const a = document.createElement('button');
        a.type = 'button';
        a.className = 'list-group-item list-group-item-action';
        a.innerHTML = `<strong>${esc(c.nombre)}</strong><span class="text-muted small ms-2">${esc(c.documento)}</span>`;
        a.onclick = () => {
            clienteId.value = c.id;
            document.getElementById('clienteNombre').textContent = c.nombre;
            document.getElementById('clienteDoc').textContent = c.documento;
            document.getElementById('clienteSeleccionado').classList.remove('d-none');
            document.getElementById('buscadorCliente').classList.add('d-none');
            document.getElementById('resultadosCliente').innerHTML = '';
            validar();
        };
        return a;
    });
    document.getElementById('cambiarCliente').onclick = () => {
        clienteId.value = '';
        document.getElementById('clienteSeleccionado').classList.add('d-none');
        document.getElementById('buscadorCliente').classList.remove('d-none');
        document.getElementById('buscarCliente').focus();
        validar();
    };

    // ---- Artículos ----
    const inputArticulo = document.getElementById('buscarArticulo');
    buscador(inputArticulo, document.getElementById('resultadosArticulo'), URL_ARTICULOS, a => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'list-group-item list-group-item-action d-flex justify-content-between';
        b.innerHTML = `<span><strong>${esc(a.codigo)}</strong> ${esc(a.descripcion)}</span>
                       <span class="small text-muted">S/ ${parseFloat(a.precio_venta).toFixed(2)} · stock ${a.stock}</span>`;
        b.onclick = () => { agregar(a, 1); inputArticulo.value = ''; document.getElementById('resultadosArticulo').innerHTML = ''; inputArticulo.focus(); };
        return b;
    });

    function agregar(a, cantidad) {
        if (items.has(a.id)) {
            items.get(a.id).cantidad = Math.min(items.get(a.id).cantidad + cantidad, a.stock);
        } else {
            items.set(a.id, { ...a, precio_venta: parseFloat(a.precio_venta), cantidad: Math.min(cantidad, a.stock) });
        }
        pintar();
    }

    function pintar() {
        const cuerpo = document.getElementById('detalle');
        cuerpo.querySelectorAll('tr.item').forEach(f => f.remove());
        document.getElementById('filaVacia').classList.toggle('d-none', items.size > 0);
        let i = 0, subtotal = 0;
        items.forEach(it => {
            const linea = it.cantidad * it.precio_venta;
            subtotal += linea;
            const tr = document.createElement('tr');
            tr.className = 'item';
            tr.innerHTML = `
                <td><strong>${esc(it.codigo)}</strong> ${esc(it.descripcion)}<div class="small text-muted">Stock disponible: ${it.stock}</div>
                    <input type="hidden" name="items[${i}][articulo_id]" value="${it.id}"></td>
                <td class="text-end">${it.precio_venta.toFixed(2)}</td>
                <td><input type="number" class="form-control form-control-sm" name="items[${i}][cantidad]" min="1" max="${it.stock}" value="${it.cantidad}"></td>
                <td class="text-end fw-semibold">${linea.toFixed(2)}</td>
                <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-icon"><i class="bi bi-x-lg"></i></button></td>`;
            tr.querySelector('input[type=number]').addEventListener('change', e => {
                let v = parseInt(e.target.value) || 1;
                it.cantidad = Math.max(1, Math.min(v, it.stock));
                pintar();
            });
            tr.querySelector('button').onclick = () => { items.delete(it.id); pintar(); };
            cuerpo.appendChild(tr);
            i++;
        });
        const igv = Math.round(subtotal * IGV * 100) / 100;
        document.getElementById('tSubtotal').textContent = soles(subtotal);
        document.getElementById('tIgv').textContent = soles(igv);
        document.getElementById('tTotal').textContent = soles(subtotal + igv);
        validar();
    }

    function validar() {
        document.getElementById('btnGuardar').disabled = !(clienteId.value && items.size > 0);
    }

    document.getElementById('formFactura').addEventListener('submit', e => {
        if (!confirm('¿Emitir la factura por ' + document.getElementById('tTotal').textContent + '?')) { e.preventDefault(); return; }
        document.getElementById('btnGuardar').disabled = true; // evita doble envío
    });

    @json($itemsPrevios).forEach(a => agregar(a, a.cantidad));
    validar();
})();
</script>
@endpush
