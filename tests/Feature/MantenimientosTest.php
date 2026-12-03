<?php

namespace Tests\Feature;

use App\Models\Articulo;
use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use App\Models\TipoDocumento;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MantenimientosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrar();
    }

    private function datosCliente(array $cambios = []): array
    {
        return $cambios + [
            'tipo_documento_id' => TipoDocumento::where('abreviatura', 'DNI')->value('id'),
            'numero_documento' => '48596321',
            'nombres' => 'Pedro',
            'apellidos' => 'Ramírez Soto',
            'ciudad_id' => Ciudad::first()->id,
            'telefono' => '987654321',
            'email' => 'pedro@correo.com',
        ];
    }

    public function test_registra_cliente(): void
    {
        $this->actingAs($this->usuario('Vendedor'))
            ->post(route('clientes.store'), $this->datosCliente())
            ->assertRedirect(route('clientes.index'));

        $this->assertDatabaseHas('clientes', ['numero_documento' => '48596321', 'nombres' => 'Pedro']);
    }

    public function test_valida_longitud_del_dni_y_documento_duplicado(): void
    {
        $admin = $this->usuario('Administrador');
        $this->actingAs($admin)->post(route('clientes.store'), $this->datosCliente(['numero_documento' => '1234567']))
            ->assertSessionHasErrors('numero_documento');

        $this->actingAs($admin)->post(route('clientes.store'), $this->datosCliente(['numero_documento' => '45781236']))
            ->assertSessionHasErrors('numero_documento');
    }

    public function test_busca_y_actualiza_cliente(): void
    {
        $admin = $this->usuario('Administrador');
        $cliente = Cliente::where('numero_documento', '45781236')->first();

        $this->actingAs($admin)->get(route('clientes.index', ['buscar' => '45781236']))
            ->assertOk()->assertSee('Quispe Mamani');

        $this->actingAs($admin)->put(route('clientes.update', $cliente), $this->datosCliente([
            'numero_documento' => '45781236', 'nombres' => 'María Elena Actualizada',
        ]))->assertRedirect(route('clientes.index'));

        $this->assertSame('María Elena Actualizada', $cliente->fresh()->nombres);
    }

    public function test_eliminar_cliente_es_borrado_logico(): void
    {
        $cliente = Cliente::first();
        $this->actingAs($this->usuario('Administrador'))->delete(route('clientes.destroy', $cliente));

        $this->assertSoftDeleted($cliente);
    }

    public function test_registra_proveedor(): void
    {
        $this->actingAs($this->usuario('Almacenero'))->post(route('proveedores.store'), [
            'tipo_documento_id' => TipoDocumento::where('abreviatura', 'RUC')->value('id'),
            'numero_documento' => '20555666777',
            'nombres' => 'Importaciones Andinas S.A.C.',
            'nombre_comercial' => 'Andinas',
            'ciudad_id' => Ciudad::first()->id,
        ])->assertRedirect(route('proveedores.index'));

        $this->assertDatabaseHas('proveedores', ['nombre_comercial' => 'Andinas']);
    }

    public function test_registra_articulo_y_crea_movimiento_inicial(): void
    {
        $this->actingAs($this->usuario('Almacenero'))->post(route('articulos.store'), [
            'codigo' => 'NUE-001',
            'descripcion' => 'Artículo nuevo de prueba',
            'tipo_articulo_id' => TipoArticulo::first()->id,
            'proveedor_id' => Proveedor::first()->id,
            'precio_costo' => 10,
            'precio_venta' => 15,
            'stock' => 30,
            'stock_minimo' => 5,
            'fecha_ingreso' => today()->toDateString(),
        ])->assertRedirect(route('articulos.index'));

        $articulo = Articulo::where('codigo', 'NUE-001')->firstOrFail();
        $this->assertDatabaseHas('movimientos_inventario', ['articulo_id' => $articulo->id, 'tipo' => 'entrada', 'stock_nuevo' => 30]);
    }

    public function test_precio_de_venta_menor_al_costo_es_rechazado(): void
    {
        $this->actingAs($this->usuario('Almacenero'))->post(route('articulos.store'), [
            'codigo' => 'NUE-002', 'descripcion' => 'X', 'tipo_articulo_id' => TipoArticulo::first()->id,
            'proveedor_id' => Proveedor::first()->id, 'precio_costo' => 20, 'precio_venta' => 15,
            'stock' => 1, 'stock_minimo' => 1, 'fecha_ingreso' => today()->toDateString(),
        ])->assertSessionHasErrors('precio_venta');
    }

    public function test_actualizar_stock_entrada_salida_y_ajuste(): void
    {
        $almacenero = $this->usuario('Almacenero');
        $articulo = Articulo::where('codigo', 'OFI-001')->first();
        $inicial = $articulo->stock;

        $this->actingAs($almacenero)->post(route('inventario.store'), ['articulo_id' => $articulo->id, 'tipo' => 'entrada', 'cantidad' => 10, 'motivo' => 'Compra']);
        $this->assertSame($inicial + 10, $articulo->fresh()->stock);

        $this->actingAs($almacenero)->post(route('inventario.store'), ['articulo_id' => $articulo->id, 'tipo' => 'salida', 'cantidad' => 3, 'motivo' => 'Merma']);
        $this->assertSame($inicial + 7, $articulo->fresh()->stock);

        $this->actingAs($almacenero)->post(route('inventario.store'), ['articulo_id' => $articulo->id, 'tipo' => 'ajuste', 'cantidad' => 50, 'motivo' => 'Conteo físico']);
        $this->assertSame(50, $articulo->fresh()->stock);

        // Una salida mayor al stock no se permite
        $this->actingAs($almacenero)->post(route('inventario.store'), ['articulo_id' => $articulo->id, 'tipo' => 'salida', 'cantidad' => 999, 'motivo' => 'Error'])
            ->assertSessionHasErrors('stock');
        $this->assertSame(50, $articulo->fresh()->stock);
    }

    public function test_catalogos_crud(): void
    {
        $admin = $this->usuario('Administrador');
        $this->actingAs($admin)->post(route('catalogos.store', 'ciudades'), ['nombre' => 'Chiclayo'])->assertSessionHas('success');
        $ciudad = Ciudad::where('nombre', 'Chiclayo')->first();
        $this->actingAs($admin)->put(route('catalogos.update', ['ciudades', $ciudad->id]), ['nombre' => 'Chiclayo Centro']);
        $this->assertDatabaseHas('ciudades', ['nombre' => 'Chiclayo Centro']);

        // Una ciudad con clientes no se puede eliminar
        $usada = Ciudad::where('nombre', 'Arequipa')->first();
        $this->actingAs($admin)->delete(route('catalogos.destroy', ['ciudades', $usada->id]))->assertSessionHas('error');
        $this->assertDatabaseHas('ciudades', ['nombre' => 'Arequipa']);
    }

    public function test_gestion_de_usuarios(): void
    {
        $admin = $this->usuario('Administrador');
        $this->actingAs($admin)->post(route('usuarios.store'), [
            'name' => 'Nuevo Vendedor', 'email' => 'nuevo@facturacion.test', 'password' => 'Clave2026',
            'password_confirmation' => 'Clave2026', 'rol' => 'Vendedor', 'activo' => 1,
        ])->assertRedirect(route('usuarios.index'));

        $nuevo = \App\Models\User::where('email', 'nuevo@facturacion.test')->first();
        $this->assertTrue($nuevo->hasRole('Vendedor'));

        // El administrador no puede desactivarse a sí mismo
        $this->actingAs($admin)->delete(route('usuarios.destroy', $admin))->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->activo);
    }
}
