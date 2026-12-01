<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavegacionPerfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_signed_in_user_has_accessible_icon_links_and_can_open_their_profile(): void
    {
        $this->get(route('profile.index'))->assertRedirect(route('login'));
        $user = User::factory()->create();

        $this->withoutVite()->actingAs($user)->get(route('home'))->assertOk()
            ->assertSee('aria-label="Favoritos"', false)
            ->assertSee('aria-label="Mensajes"', false)
            ->assertSee('aria-label="Mi perfil"', false)
            ->assertSee(asset('imagenes/fav.svg'))
            ->assertSee(asset('imagenes/chat.svg'))
            ->assertSee(asset('imagenes/perfil.svg'))
            ->assertSee(asset('imagenes/logo.svg'));

        $this->get(route('profile.index'))->assertOk()->assertSee('@' . $user->username)
            ->assertDontSee($user->email)->assertSee(route('listings.mine'))->assertSee(route('trades.mine'))
            ->assertSeeInOrder(['Mi perfil', 'biograf', 'Mi actividad'])
            ->assertSee(asset('imagenes/logo.svg'));
        $this->get(route('profile.edit'))->assertOk()->assertSee($user->email)
            ->assertSee(route('profile.email'))->assertSee(route('profile.password'));
    }

    public function test_profile_edit_updates_only_the_signed_in_users_profile_fields(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
        $this->patch(route('profile.update'), ['name' => 'Sin sesion'])->assertRedirect(route('login'));

        $this->withoutVite()->actingAs($user)->get(route('profile.edit'))
            ->assertOk()->assertSee($user->name)->assertSee($user->username)->assertDontSee($other->email);

        $this->post(route('profile.update'), [
            '_method' => 'PATCH',
            'name' => 'Coleccionista',
            'username' => 'coleccionista_actual',
            'bio' => 'Colecciono photocards de Twice.',
            'location' => 'Madrid',
            'user_id' => $other->id,
            'email' => 'otro@example.test',
            'password' => 'some-other-password',
        ])->assertRedirect(route('profile.index'))->assertSessionHas('status', 'Perfil actualizado.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Coleccionista',
            'username' => 'coleccionista_actual',
            'bio' => 'Colecciono photocards de Twice.',
            'location' => 'Madrid',
            'email' => $user->email,
            'password' => $user->password,
        ]);
        $this->assertDatabaseHas('users', ['id' => $other->id, 'name' => $other->name, 'username' => $other->username]);
        $this->get(route('profile.index'))->assertOk()
            ->assertSee('@coleccionista_actual')->assertSee('Colecciono photocards de Twice.')->assertSee('Madrid');
    }

    public function test_user_can_keep_their_username_and_clear_optional_fields_but_cannot_take_another_username(): void
    {
        $user = User::factory()->create([
            'username' => 'coleccionista.v1', 'bio' => 'Mi bio anterior', 'location' => 'Madrid',
        ]);
        $other = User::factory()->create(['username' => 'otra_cuenta']);
        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nombre nuevo',
            'username' => $other->username,
        ])->assertSessionHasErrors('username');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => $user->name, 'bio' => 'Mi bio anterior']);

        $this->patch(route('profile.update'), [
            'name' => 'Nombre nuevo',
            'username' => 'otro.nombre',
        ])->assertSessionHasErrors('username');

        $this->patch(route('profile.update'), [
            'name' => 'Nombre nuevo',
            'username' => $user->username,
            'bio' => '',
            'location' => '',
        ])->assertRedirect(route('profile.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id, 'name' => 'Nombre nuevo', 'username' => $user->username, 'bio' => null, 'location' => null,
        ]);
    }
}
