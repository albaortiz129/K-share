<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_browse_but_cannot_publish(): void
    {
        $this->withoutVite()->get(route('listings.index'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('listings.create'))->assertRedirect(route('login'));
        $this->post(route('listings.store'), $this->listingData())->assertRedirect(route('login'));
        $this->assertDatabaseCount('listings', 0);
    }

    public function test_registration_login_and_publishing_under_the_actual_account(): void
    {
        $this->withoutVite();
        $this->post(route('register.store'), [
            'username' => 'coleccionista',
            'name' => 'Coleccionista',
            'email' => 'coleccionista@example.test',
            'password' => 'test-password',
            'password_confirmation' => 'test-password',
        ])->assertRedirect(route('home'));

        $user = User::where('username', 'coleccionista')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->get(route('listings.create'))->assertRedirect(route('login'));
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'test-password',
        ])->assertRedirect(route('listings.create'));
        $this->get(route('listings.create'))->assertOk();
        $this->post(route('listings.store'), $this->listingData())->assertRedirect(route('home'));

        $listing = Listing::sole();
        $this->assertSame($user->id, $listing->user_id);
        $this->get(route('home'))->assertSee('Nayeon');
        $this->get(route('listings.show', $listing))->assertOk()->assertSee('Nayeon');
    }

    public function test_invalid_price_does_not_create_a_card_or_listing(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('listings.store'), array_replace($this->listingData(), ['price' => '1000000.00']))
            ->assertSessionHasErrors('price');

        $this->assertDatabaseCount('photocards', 0);
        $this->assertDatabaseCount('listings', 0);
    }

    private function listingData(): array
    {
        return [
            'group_name' => 'Twice',
            'idol_name' => 'Nayeon',
            'rarity' => 'POB',
            'album_era' => 'With YOU-th',
            'image_url' => 'imagenes/logo.png',
            'price' => '12.50',
        ];
    }
}
