<div class="row g-3">
    <x-seleccion name="tipo_documento_id" label="Tipo de documento" :opciones="$tiposDocumento" :value="$proveedor->tipo_documento_id"
                 :texto="fn ($t) => $t->abreviatura.' - '.$t->descripcion" required col="col-md-4" />
    <x-campo name="numero_documento" label="Número de documento" :value="$proveedor->numero_documento" required col="col-md-4" maxlength="12" />
    <x-seleccion name="ciudad_id" label="Ciudad" :opciones="$ciudades" :value="$proveedor->ciudad_id" texto="nombre" required col="col-md-4" />
    <x-campo name="nombre_comercial" label="Nombre comercial" :value="$proveedor->nombre_comercial" required />
    <x-campo name="nombres" label="Razón social o nombres del contacto" :value="$proveedor->nombres" required />
    <x-campo name="apellidos" label="Apellidos del contacto" :value="$proveedor->apellidos" />
    <x-campo name="direccion" label="Dirección" :value="$proveedor->direccion" />
    <x-campo name="telefono" label="Teléfono" :value="$proveedor->telefono" />
    <x-campo name="email" label="Correo electrónico" type="email" :value="$proveedor->email" />
</div>
