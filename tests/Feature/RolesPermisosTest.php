<?php

namespace Tests\Feature;

use App\Models\Factura;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesPermisosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrar();
    }

    public function test_vendedor_no_accede_a_usuarios_ni_proveedores(): void
    {
        $vendedor = $this->usuario('Vendedor');
        $this->actingAs($vendedor)->get(route('usuarios.index'))->assertForbidden();
        $this->actingAs($vendedor)->get(route('proveedores.index'))->assertForbidden();
        $this->actingAs($vendedor)->get(route('inventario.create'))->assertForbidden();
    }

    public function test_almacenero_no_puede_facturar(): void
    {
        $almacenero = $this->usuario('Almacenero');
        $this->actingAs($almacenero)->get(route('facturas.create'))->assertForbidden();
        $this->actingAs($almacenero)->get(route('clientes.index'))->assertForbidden();
        $this->actingAs($almacenero)->get(route('inventario.create'))->assertOk();
    }

    public function test_vendedor_solo_ve_sus_facturas(): void
    {
        [$v1, $v2] = \App\Models\User::role('Vendedor')->get();
        $ajena = Factura::where('user_id', '!=', $v1->id)->firstOrFail();

        $this->actingAs($v1)->get(route('facturas.show', $ajena))->assertForbidden();
        $this->actingAs($v1)->get(route('facturas.pdf', $ajena))->assertForbidden();

        $propia = Factura::where('user_id', $v1->id)->first();
        if ($propia) {
            $this->actingAs($v1)->get(route('facturas.show', $propia))->assertOk();
        }
    }

    public function test_solo_administrador_anula_facturas(): void
    {
        $factura = Factura::first();
        $this->actingAs($this->usuario('Vendedor'))
            ->post(route('facturas.anular', $factura), ['motivo' => 'Error de prueba'])->assertForbidden();
    }

    public function test_administrador_modifica_permisos_de_un_rol(): void
    {
        $rol = \Spatie\Permission\Models\Role::findByName('Vendedor');
        $this->actingAs($this->usuario('Administrador'))
            ->put(route('roles.update', $rol), ['permisos' => ['dashboard.ver', 'facturas.ver']])
            ->assertRedirect(route('roles.index'));

        $this->assertFalse($this->usuario('Vendedor')->fresh()->can('facturas.crear'));
    }

    /** Recorre todas las pantallas GET por rol y verifica que no haya errores 500. */
    public function test_todas_las_pantallas_cargan_sin_errores(): void
    {
        $factura = Factura::first();
        $articulo = \App\Models\Articulo::first();
        $cliente = \App\Models\Cliente::first();
        $proveedor = \App\Models\Proveedor::first();

        $rutas = [
            route('dashboard'), route('perfil.edit'),
            route('clientes.index'), route('clientes.create'), route('clientes.show', $cliente), route('clientes.edit', $cliente), route('clientes.buscar', ['q' => 'ma']),
            route('proveedores.index'), route('proveedores.create'), route('proveedores.show', $proveedor), route('proveedores.edit', $proveedor),
            route('articulos.index', ['stock_bajo' => 1]), route('articulos.create'), route('articulos.show', $articulo), route('articulos.edit', $articulo), route('articulos.buscar', ['q' => 'ar']),
            route('inventario.index'), route('inventario.create'), route('inventario.kardex', $articulo),
            route('facturas.index'), route('facturas.create'), route('facturas.show', $factura), route('facturas.pdf', $factura),
            route('devoluciones.index'), route('devoluciones.create', $factura),
            route('reportes.index'), route('reportes.ventas'), route('reportes.mas-vendidos'), route('reportes.inventario'),
            route('catalogos.index', 'tipos-documento'), route('catalogos.index', 'ciudades'), route('catalogos.index', 'formas-pago'),
            route('usuarios.index'), route('usuarios.create'), route('usuarios.edit', 1),
            route('roles.index'), route('roles.edit', 2),
        ];

        foreach (['Administrador', 'Vendedor', 'Almacenero'] as $rol) {
            $user = $this->usuario($rol);
            foreach ($rutas as $url) {
                $status = $this->actingAs($user)->get($url)->getStatusCode();
                $this->assertContains($status, [200, 403], "{$rol} → {$url} devolvió {$status}");
            }
        }
    }
}
