<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class RecuperacionContrasenaTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_links_to_password_recovery(): void
    {
        $this->withoutVite()->get(route('login'))->assertOk()
            ->assertSee(route('password.request'))->assertSee('Has olvidado tu contrase&ntilde;a?', false);
        $this->get(route('password.request'))->assertOk()->assertSee(route('password.email'));
    }

    public function test_recovery_does_not_disclose_whether_an_email_is_registered(): void
    {
        Notification::fake();
        config(['app.url' => 'https://kshare.example.test']);
        $usuario = User::factory()->create();
        $aviso = "Si hay una cuenta con ese correo, recibir\u{00E1}s un enlace para restablecer la contrase\u{00F1}a.";

        $this->post(route('password.email'), ['email' => $usuario->email])->assertSessionHas('status', $aviso);
        $this->post(route('password.email'), ['email' => 'sin-cuenta@example.test'])->assertSessionHas('status', $aviso);

        Notification::assertSentTo($usuario, ResetPassword::class, function (ResetPassword $notificacion) use ($usuario) {
            $correo = $notificacion->toMail($usuario);
            $this->assertSame("K-Share: restablece tu contrase\u{00F1}a", $correo->subject);
            $this->assertStringStartsWith('https://kshare.example.test/restablecer-contrasena?', $correo->actionUrl);

            return true;
        });
        Notification::assertCount(1);
    }

    public function test_a_reset_link_only_works_once_and_replaces_the_password(): void
    {
        $usuario = User::factory()->create(['password' => 'clave-anterior']);
        $token = Password::createToken($usuario);
        $enlace = route('password.reset', ['email' => $usuario->email, 'token' => $token]);
        $datos = [
            'email' => $usuario->email,
            'token' => $token,
            'password' => 'clave-nueva-123',
            'password_confirmation' => 'clave-nueva-123',
        ];

        $this->withoutVite()->get($enlace)->assertOk()
            ->assertHeader('Referrer-Policy', 'no-referrer')->assertSee(route('password.update'));
        $this->from($enlace)->post(route('password.update'), array_replace($datos, ['password_confirmation' => 'distinta-123']))
            ->assertSessionHasErrors('password')->assertSessionMissing('_old_input.token');
        $this->post(route('password.update'), $datos)->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertTrue(Hash::check('clave-nueva-123', $usuario->fresh()->password));
        $this->assertDatabaseCount('password_reset_tokens', 0);

        $this->post(route('password.update'), $datos)->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');
        $this->post(route('login.store'), ['email' => $usuario->email, 'password' => 'clave-anterior'])->assertSessionHasErrors('email');
        $this->post(route('login.store'), ['email' => $usuario->email, 'password' => 'clave-nueva-123'])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_expired_recovery_links_cannot_change_a_password(): void
    {
        $usuario = User::factory()->create(['password' => 'clave-anterior']);
        $token = Password::createToken($usuario);
        $this->travel(61)->minutes();

        $this->post(route('password.update'), [
            'email' => $usuario->email,
            'token' => $token,
            'password' => 'clave-nueva-123',
            'password_confirmation' => 'clave-nueva-123',
        ])->assertRedirect(route('password.request'))->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('clave-anterior', $usuario->fresh()->password));
    }

    public function test_log_mailer_does_not_generate_recovery_tokens(): void
    {
        Notification::fake();
        config(['mail.default' => 'log']);
        $usuario = User::factory()->create();

        $this->post(route('password.email'), ['email' => $usuario->email])
            ->assertSessionHas('status', "La recuperaci\u{00F3}n por correo a\u{00FA}n no est\u{00E1} disponible.");
        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }
}
