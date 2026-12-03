@extends('layouts.app')
@section('title', 'Actualizar stock')

@section('content')
<x-page-header titulo="Actualizar stock de artículos" icono="bi-arrow-left-right" :migas="['Inventario' => route('inventario.index'), 'Actualizar stock' => null]" />

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('inventario.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="articulo_id" class="form-label required">Artículo</label>
                            <select name="articulo_id" id="articulo_id" class="form-select @error('articulo_id') is-invalid @enderror" required>
                                <option value="">Seleccione un artículo...</option>
                                @foreach ($articulos as $a)
                                    <option value="{{ $a->id }}" data-stock="{{ $a->stock }}" @selected(old('articulo_id', $seleccionado) == $a->id)>
                                        {{ $a->codigo }} — {{ $a->descripcion }} (stock: {{ $a->stock }})
                                    </option>
                                @endforeach
                            </select>
                            @error('articulo_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tipo" class="form-label required">Tipo de movimiento</label>
                            <select name="tipo" id="tipo" class="form-select" required>
                                <option value="entrada" @selected(old('tipo') === 'entrada')>Entrada (compra a proveedor)</option>
                                <option value="salida" @selected(old('tipo') === 'salida')>Salida (merma, vencimiento, pérdida)</option>
                                <option value="ajuste" @selected(old('tipo') === 'ajuste')>Ajuste (conteo físico)</option>
                            </select>
                        </div>
                        <x-campo name="cantidad" label="Cantidad" type="number" min="0" required />
                        <x-campo name="motivo" label="Motivo / documento de referencia" required col="col-12" placeholder="Ej.: Compra según guía 001-4587" />
                        <div class="col-12">
                            <div class="alert alert-info mb-0 small" id="previo">Seleccione un artículo para ver el stock resultante.</div>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i>Registrar movimiento</button>
                        <a href="{{ route('inventario.index') }}" class="btn btn-light">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> ¿Cómo funciona?</div>
            <div class="card-body small">
                <p><strong>Entrada:</strong> suma la cantidad al stock (ingreso de mercadería).</p>
                <p><strong>Salida:</strong> resta la cantidad (no puede dejar el stock negativo).</p>
                <p><strong>Ajuste:</strong> la cantidad es el stock real contado; el sistema registra la diferencia.</p>
                <p class="mb-0">Cada movimiento queda guardado en el <strong>kardex</strong> con fecha, usuario, stock anterior y stock nuevo.
                   Las ventas y devoluciones actualizan el stock automáticamente.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const sel = document.getElementById('articulo_id'), tipo = document.getElementById('tipo'),
          cant = document.getElementById('cantidad'), previo = document.getElementById('previo');
    function actualizar() {
        const op = sel.selectedOptions[0];
        if (!op || !op.value) { previo.textContent = 'Seleccione un artículo para ver el stock resultante.'; return; }
        const stock = parseInt(op.dataset.stock), c = parseInt(cant.value || 0);
        const nuevo = tipo.value === 'entrada' ? stock + c : tipo.value === 'salida' ? stock - c : c;
        previo.className = 'alert mb-0 small ' + (nuevo < 0 ? 'alert-danger' : 'alert-info');
        previo.innerHTML = `Stock actual: <strong>${stock}</strong> → stock resultante: <strong>${nuevo}</strong>` + (nuevo < 0 ? ' (no permitido)' : '');
    }
    [sel, tipo, cant].forEach(el => el.addEventListener('input', actualizar));
    actualizar();
</script>
@endpush
