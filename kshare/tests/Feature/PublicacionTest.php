<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PublicacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_can_be_closed_without_disabling_login(): void
    {
        config(['kshare.registro_abierto' => false]);
        $this->withoutVite()->get(route('login'))->assertOk()
            ->assertDontSee(route('register'))
            ->assertSee('registro p&uacute;blico', false);
        $this->get(route('register'))->assertForbidden();
        $this->post(route('register.store'), [
            'username' => 'coleccionista',
            'name' => 'Coleccionista',
            'email' => 'coleccionista@example.test',
            'password' => 'clave-de-prueba',
            'password_confirmation' => 'clave-de-prueba',
        ])->assertForbidden();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_operator_can_create_an_account_without_opening_public_registration(): void
    {
        config(['kshare.registro_abierto' => false]);
        $this->artisan('cuentas:crear', ['usuario' => 'coleccionista'])
            ->expectsQuestion('Nombre visible', 'Coleccionista')
            ->expectsQuestion('Correo', 'coleccionista@example.test')
            ->expectsQuestion("Contrase\u{00F1}a", 'clave-de-prueba')
            ->expectsQuestion("Repite la contrase\u{00F1}a", 'clave-de-prueba')
            ->assertSuccessful();

        $usuario = User::sole();
        $this->assertSame('coleccionista', $usuario->username);
        $this->assertTrue(Hash::check('clave-de-prueba', $usuario->password));
    }
}
