<div class="row g-3">
    <x-campo name="codigo" label="Código" :value="$articulo->codigo" required col="col-md-3" maxlength="20" placeholder="ABA-010" />
    <x-campo name="descripcion" label="Descripción" :value="$articulo->descripcion" required col="col-md-9" />
    <x-seleccion name="tipo_articulo_id" label="Tipo de artículo" :opciones="$tipos" :value="$articulo->tipo_articulo_id" required />
    <x-seleccion name="proveedor_id" label="Proveedor" :opciones="$proveedores" :value="$articulo->proveedor_id" texto="nombre_comercial" required />
    <x-campo name="precio_costo" label="Precio de costo (S/)" type="number" step="0.01" min="0" :value="$articulo->precio_costo" required col="col-md-3" />
    <x-campo name="precio_venta" label="Precio de venta sin IGV (S/)" type="number" step="0.01" min="0" :value="$articulo->precio_venta" required col="col-md-3" />
    @if ($articulo->exists)
        <div class="col-md-3">
            <label class="form-label">Stock actual</label>
            <input type="text" class="form-control" value="{{ $articulo->stock }}" disabled>
            <div class="form-text">Se modifica desde <a href="{{ route('inventario.create', ['articulo_id' => $articulo->id]) }}">Inventario</a>.</div>
        </div>
    @else
        <x-campo name="stock" label="Stock inicial" type="number" min="0" :value="$articulo->stock ?? 0" required col="col-md-3" />
    @endif
    <x-campo name="stock_minimo" label="Stock mínimo" type="number" min="0" :value="$articulo->stock_minimo" required col="col-md-3" />
    <x-campo name="fecha_ingreso" label="Fecha de ingreso" type="date" :value="$articulo->fecha_ingreso?->format('Y-m-d')" required col="col-md-4" />
    <div class="col-md-8">
        <label for="imagen" class="form-label">Imagen (opcional)</label>
        <input type="file" name="imagen" id="imagen" accept="image/*" class="form-control @error('imagen') is-invalid @enderror">
        @error('imagen')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($articulo->imagen)
            <img src="{{ asset('storage/'.$articulo->imagen) }}" class="mt-2 rounded border" height="80" alt="">
        @endif
    </div>
</div>
