<div class="row g-3">
    <x-seleccion name="tipo_documento_id" label="Tipo de documento" :opciones="$tiposDocumento" :value="$cliente->tipo_documento_id"
                 :texto="fn ($t) => $t->abreviatura.' - '.$t->descripcion" required col="col-md-4" />
    <x-campo name="numero_documento" label="Número de documento" :value="$cliente->numero_documento" required col="col-md-4" maxlength="12" />
    <x-seleccion name="ciudad_id" label="Ciudad" :opciones="$ciudades" :value="$cliente->ciudad_id" texto="nombre" required col="col-md-4" />
    <x-campo name="nombres" label="Nombres o razón social" :value="$cliente->nombres" required />
    <x-campo name="apellidos" label="Apellidos" :value="$cliente->apellidos" ayuda="Dejar vacío si el cliente es una empresa (RUC)." />
    <x-campo name="direccion" label="Dirección" :value="$cliente->direccion" col="col-md-12" />
    <x-campo name="telefono" label="Teléfono" :value="$cliente->telefono" />
    <x-campo name="email" label="Correo electrónico" type="email" :value="$cliente->email" />
</div>
