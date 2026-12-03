<?php

namespace Tests\Feature;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\FormaPago;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrar();
    }

    private function token(string $email): string
    {
        return $this->postJson('/api/login', ['email' => $email, 'password' => 'password'])
            ->assertOk()->assertJsonStructure(['token', 'tipo', 'usuario' => ['id', 'nombre', 'rol']])
            ->json('token');
    }

    public function test_sin_token_responde_401(): void
    {
        $this->getJson('/api/articulos')->assertUnauthorized();
    }

    public function test_login_incorrecto_responde_401(): void
    {
        $this->postJson('/api/login', ['email' => 'admin@facturacion.test', 'password' => 'x'])->assertUnauthorized();
    }

    public function test_lista_y_muestra_articulos(): void
    {
        $token = $this->token('jvelasquez@facturacion.test');

        $this->withToken($token)->getJson('/api/articulos?buscar=arroz')
            ->assertOk()
            ->assertJsonPath('data.0.codigo', 'ABA-001')
            ->assertJsonMissingPath('data.0.precio_costo'); // el vendedor no ve costos

        $articulo = Articulo::first();
        $this->withToken($token)->getJson("/api/articulos/{$articulo->id}")->assertOk()->assertJsonPath('data.id', $articulo->id);
    }

    public function test_crud_de_clientes_por_api(): void
    {
        $token = $this->token('admin@facturacion.test');

        $id = $this->withToken($token)->postJson('/api/clientes', [
            'tipo_documento_id' => 1, 'numero_documento' => '71234567', 'nombres' => 'API', 'apellidos' => 'Cliente', 'ciudad_id' => 1,
        ])->assertCreated()->json('data.id');

        $this->withToken($token)->putJson("/api/clientes/{$id}", [
            'tipo_documento_id' => 1, 'numero_documento' => '71234567', 'nombres' => 'API Editado', 'ciudad_id' => 1,
        ])->assertOk()->assertJsonPath('data.nombres', 'API Editado');

        $this->withToken($token)->postJson('/api/clientes', ['nombres' => ''])->assertUnprocessable()
            ->assertJsonValidationErrors(['tipo_documento_id', 'numero_documento', 'nombres', 'ciudad_id']);

        $this->withToken($token)->deleteJson("/api/clientes/{$id}")->assertOk();
        $this->assertSoftDeleted('clientes', ['id' => $id]);
    }

    public function test_permisos_se_aplican_en_la_api(): void
    {
        $token = $this->token('achoque@facturacion.test'); // almacenero
        $this->withToken($token)->getJson('/api/clientes')->assertForbidden();
        $this->withToken($token)->getJson('/api/facturas')->assertForbidden();
    }

    public function test_registra_factura_por_api(): void
    {
        $token = $this->token('jvelasquez@facturacion.test');
        $articulo = Articulo::where('codigo', 'BEB-002')->first();

        $this->withToken($token)->postJson('/api/facturas', [
            'cliente_id' => Cliente::first()->id,
            'forma_pago_id' => FormaPago::first()->id,
            'items' => [['articulo_id' => $articulo->id, 'cantidad' => 2]],
        ])->assertCreated()->assertJsonPath('data.total', 15.34); // 2*6.50*1.18

        $this->withToken($token)->getJson('/api/facturas')->assertOk()->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_me_y_logout(): void
    {
        $token = $this->token('admin@facturacion.test');
        $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('rol', 'Administrador');
        $this->withToken($token)->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
