<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdiomaTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_validation_uses_spanish_field_names(): void
    {
        $this->post(route('register.store'), [])->assertSessionHasErrors([
            'username' => 'Completa el campo nombre de usuario.',
            'email' => "Completa el campo correo electr\u{00F3}nico.",
        ]);
    }

    public function test_registration_checks_the_same_password_byte_limit_as_profile(): void
    {
        $password = str_repeat("\u{00E1}", 37);
        $this->post(route('register.store'), [
            'name' => 'Coleccionista',
            'username' => 'coleccionista',
            'email' => 'coleccionista@example.test',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertSessionHasErrors([
            'password' => "La contrase\u{00F1}a no puede superar los 72 bytes.",
        ]);
        $this->assertDatabaseCount('users', 0);
    }
}
