<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Photocard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritosAnunciosTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_need_an_account_to_save_or_view_favorites(): void
    {
        $listing = $this->listing();

        $this->get(route('favorites.index'))->assertRedirect(route('login'));
        $this->patch(route('favorites.update', $listing), ['saved' => '1'])->assertRedirect(route('login'));
        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_saving_from_the_market_marks_the_card_everywhere_and_does_not_duplicate_it(): void
    {
        $user = User::factory()->create();
        $listing = $this->listing();
        $market = route('listings.index', ['q' => 'Nayeon']);

        $this->withoutVite()->actingAs($user)->from($market);
        $this->patch(route('favorites.update', $listing), ['saved' => '1'])->assertRedirect($market);
        $this->patch(route('favorites.update', $listing), ['saved' => '1'])->assertRedirect();
        $this->assertDatabaseCount('wishlists', 1);
        $this->assertDatabaseHas('wishlists', ['user_id' => $user->id, 'photocard_id' => $listing->photocard_id]);

        $this->get(route('home'))->assertOk()->assertSee('Quitar de favoritos');
        $this->get($market)->assertOk()->assertSee('Quitar de favoritos');
        $this->get(route('listings.show', $listing))->assertOk()->assertSee('Quitar de favoritos')
            ->assertSee(asset('imagenes/fav_anuncios.svg'))->assertSee('12,50');

        $listing->update(['is_sold' => true]);
        $this->get(route('favorites.index'))->assertOk()->assertSee('Nayeon')->assertSee('Vendido');
        $this->patch(route('favorites.update', $listing), ['saved' => '0'])->assertRedirect();
        $this->get(route('favorites.index'))->assertOk()->assertSee('No has guardado ninguna photocard');
        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_each_account_only_sees_and_changes_its_own_favorites(): void
    {
        [$first, $second] = User::factory()->count(2)->create()->all();
        $listing = $this->listing();

        $this->actingAs($first)->patch(route('favorites.update', $listing), ['saved' => '1']);
        $this->withoutVite()->actingAs($second)->get(route('favorites.index'))
            ->assertOk()->assertDontSee('Nayeon');
        $this->get(route('listings.show', $listing))->assertOk()->assertSee('Guardar en favoritos');
        $this->patch(route('favorites.update', $listing), ['saved' => '0', 'user_id' => $first->id])->assertRedirect();
        $this->assertDatabaseHas('wishlists', ['user_id' => $first->id, 'photocard_id' => $listing->photocard_id]);
    }

    private function listing(): Listing
    {
        $card = Photocard::create([
            'group_name' => 'Twice',
            'idol_name' => 'Nayeon',
            'album_era' => 'Formula of Love',
            'rarity' => 'POB',
            'image_url' => 'https://example.test/card.jpg',
        ]);

        return Listing::create([
            'user_id' => User::factory()->create()->id,
            'photocard_id' => $card->id,
            'price' => '12.50',
        ]);
    }
}
