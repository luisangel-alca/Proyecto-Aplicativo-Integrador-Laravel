<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrar(false);
    }

    public function test_invitado_es_redirigido_al_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('Ingresar');
    }

    public function test_usuario_inicia_sesion_con_credenciales_correctas(): void
    {
        $this->post(route('login.store'), ['email' => 'admin@facturacion.test', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_credenciales_incorrectas_son_rechazadas(): void
    {
        $this->post(route('login.store'), ['email' => 'admin@facturacion.test', 'password' => 'otra'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_usuario_inactivo_no_puede_ingresar(): void
    {
        User::where('email', 'achoque@facturacion.test')->update(['activo' => false]);

        $this->post(route('login.store'), ['email' => 'achoque@facturacion.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_bloqueo_tras_cinco_intentos_fallidos(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['email' => 'admin@facturacion.test', 'password' => 'mal']);
        }
        $this->post(route('login.store'), ['email' => 'admin@facturacion.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_cambio_de_contrasena(): void
    {
        $user = $this->usuario('Vendedor');

        $this->actingAs($user)->put(route('perfil.password'), [
            'password_actual' => 'password', 'password' => 'Nueva2026', 'password_confirmation' => 'Nueva2026',
        ])->assertSessionHas('success');

        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'Nueva2026'])->assertRedirect(route('dashboard'));
    }
}
