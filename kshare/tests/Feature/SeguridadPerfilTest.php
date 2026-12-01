<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeguridadPerfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_change_requires_the_current_password_and_a_matching_confirmation(): void
    {
        $user = User::factory()->create(['password' => 'anterior123']);
        $this->get(route('profile.security'))->assertRedirect(route('login'));
        $this->patch(route('profile.password'), [])->assertRedirect(route('login'));

        $this->withoutVite()->actingAs($user)->get(route('profile.security'))->assertOk()
            ->assertSee('autocomplete="current-password"', false);
        $this->patch(route('profile.password'), [
            'current_password' => 'incorrecta',
            'password' => 'nueva12345',
            'password_confirmation' => 'nueva12345',
        ])->assertSessionHasErrors('current_password')
            ->assertSessionMissing('_old_input.current_password')
            ->assertSessionMissing('_old_input.password');
        $this->patch(route('profile.password'), [
            'current_password' => 'anterior123',
            'password' => 'nueva12345',
            'password_confirmation' => 'otra12345',
        ])->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('anterior123', $user->fresh()->password));
    }

    public function test_the_new_password_is_hashed_and_replaces_the_old_login(): void
    {
        $user = User::factory()->create(['password' => 'anterior123']);
        $originalToken = $user->getRememberToken();
        $this->actingAs($user)->patch(route('profile.password'), [
            'current_password' => 'anterior123',
            'password' => 'nueva12345',
            'password_confirmation' => 'nueva12345',
        ])->assertRedirect(route('profile.security'));
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('nueva12345', $user->fresh()->password));
        $this->assertNotSame($originalToken, $user->fresh()->getRememberToken());

        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'anterior123'])
            ->assertSessionHasErrors('email');
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'nueva12345'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_avatar_can_be_uploaded_replaced_and_removed(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['username' => 'perfil_prueba']);
        $datos = ['_method' => 'PATCH', 'name' => $user->name, 'username' => $user->username];

        $this->withoutVite()->actingAs($user)->post(route('profile.update'), $datos + ['foto' => $this->png()])
            ->assertRedirect(route('profile.index'));
        $primera = $user->fresh()->profile_image;
        Storage::disk('public')->assertExists($primera);
        $this->get(route('profile.index'))->assertOk()->assertSee(asset('storage/' . $primera));

        $this->post(route('profile.update'), $datos + ['foto' => $this->png(), 'quitar_foto' => '1'])
            ->assertSessionHasErrors('foto');
        $this->assertSame($primera, $user->fresh()->profile_image);
        $this->post(route('profile.update'), $datos + ['foto' => $this->png()])
            ->assertRedirect(route('profile.index'));
        $segunda = $user->fresh()->profile_image;
        Storage::disk('public')->assertMissing($primera);
        Storage::disk('public')->assertExists($segunda);

        $this->post(route('profile.update'), $datos + ['quitar_foto' => '1'])->assertRedirect(route('profile.index'));
        $this->assertNull($user->fresh()->profile_image);
        Storage::disk('public')->assertMissing($segunda);
    }

    private function png(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'perfil.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jKp0AAAAASUVORK5CYII='),
        );
    }
}
