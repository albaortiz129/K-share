<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Photocard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_my_listings_requires_a_session_and_shows_only_owned_listings(): void
    {
        $owner = User::factory()->create();
        $own = $this->listing($owner, 'Nayeon');
        $this->listing(User::factory()->create(), 'Jeongyeon');

        $this->get(route('listings.mine'))->assertRedirect(route('login'));
        $this->patch(route('listings.availability', $own), ['is_sold' => '1'])
            ->assertRedirect(route('login'));

        $this->withoutVite()->actingAs($owner)->get(route('listings.mine'))
            ->assertOk()->assertSee('Nayeon')->assertDontSee('Jeongyeon');
    }

    public function test_owner_can_mark_a_listing_as_sold_and_make_it_available_again(): void
    {
        $owner = User::factory()->create();
        $listing = $this->listing($owner, 'Nayeon');

        $this->withoutVite()->actingAs($owner)->patch(route('listings.availability', $listing), ['is_sold' => '1'])
            ->assertRedirect(route('listings.mine'));
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'is_sold' => true]);
        $this->get(route('listings.mine'))->assertOk()->assertSee('Volver a poner disponible');
        $this->get(route('listings.index'))->assertOk()->assertDontSee('Nayeon');
        $this->get(route('home'))->assertOk()->assertDontSee('Nayeon');

        $this->actingAs(User::factory()->create())->get(route('listings.show', $listing))
            ->assertOk()->assertSee('Vendido')->assertDontSee('Contactar');

        $this->actingAs($owner)->patch(route('listings.availability', $listing), ['is_sold' => '0'])
            ->assertRedirect(route('listings.mine'));
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'is_sold' => false]);
        $this->get(route('home'))->assertOk()->assertSee('Nayeon');
    }

    public function test_another_account_cannot_change_a_listing_and_invalid_states_are_rejected(): void
    {
        $owner = User::factory()->create();
        $listing = $this->listing($owner, 'Nayeon');

        $this->actingAs(User::factory()->create())
            ->patch(route('listings.availability', $listing), ['is_sold' => '1'])->assertForbidden();
        $this->actingAs($owner)
            ->patch(route('listings.availability', $listing), ['is_sold' => 'invalid'])->assertSessionHasErrors('is_sold');
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'is_sold' => false]);
    }

    public function test_owner_can_edit_price_and_description_without_replacing_the_photo_or_reopening_the_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $this->listing($owner, 'Nayeon');
        $listing->update(['is_sold' => true, 'description' => 'Descripcion anterior']);
        $existingImage = $listing->photocard->image_url;

        $this->withoutVite()->actingAs($owner)->get(route('listings.mine'))
            ->assertOk()->assertSee(route('listings.edit', $listing));
        $this->get(route('listings.edit', $listing))
            ->assertOk()->assertSee($existingImage)->assertSee('Descripcion anterior');
        $this->post(route('listings.update', $listing), [
            '_method' => 'PATCH',
            'price' => '9.45',
            'description' => 'Nuevo precio.',
            'image_url' => '',
            'is_sold' => '0',
        ])->assertRedirect(route('listings.mine'))->assertSessionHas('status', 'Cambios guardados.');

        $this->assertDatabaseHas('listings', [
            'id' => $listing->id, 'price' => '9.45', 'description' => 'Nuevo precio.',
            'is_sold' => true, 'user_id' => $owner->id,
        ]);
        $this->assertSame($existingImage, $listing->photocard->fresh()->image_url);
        $this->assertDatabaseCount('listings', 1);
        $this->assertDatabaseCount('photocards', 1);
    }

    public function test_only_the_owner_can_open_or_submit_the_edit_form(): void
    {
        $listing = $this->listing(User::factory()->create(), 'Nayeon');

        $this->get(route('listings.edit', $listing))->assertRedirect(route('login'));
        $this->patch(route('listings.update', $listing), ['price' => '1.00'])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->get(route('listings.edit', $listing))->assertForbidden();
        $this->patch(route('listings.update', $listing), ['price' => '1.00'])->assertForbidden();
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'price' => '12.50']);
    }

    private function listing(User $owner, string $idol): Listing
    {
        $card = Photocard::create([
            'group_name' => 'Twice',
            'idol_name' => $idol,
            'album_era' => 'Formula of Love',
            'rarity' => 'POB',
            'image_url' => 'https://example.test/card.jpg',
        ]);

        return Listing::create([
            'user_id' => $owner->id,
            'photocard_id' => $card->id,
            'price' => '12.50',
        ]);
    }
}
