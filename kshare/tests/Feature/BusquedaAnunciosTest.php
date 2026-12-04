<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Photocard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusquedaAnunciosTest extends TestCase
{
    use RefreshDatabase;

    public function test_market_form_submits_to_listing_search(): void
    {
        $this->withoutVite()->get(route('home'))->assertOk()
            ->assertSee('<form action="' . route('listings.index') . '" method="GET" role="search"', false)
            ->assertSee('id="buscar-mercado" type="search" name="q"', false);
    }


    public function test_search_combines_terms_and_excludes_sold_cards(): void
    {
        $seller = User::factory()->create();
        $match = $this->publish($seller, 'Nayeon', 'Twice', 'Formula of Love', 10);
        $this->publish($seller, 'Mina', 'Twice', 'Ready to Be', 6);
        $this->publish($seller, 'Nayeon', 'Twice', 'Formula of Love', 8, sold: true);

        $response = $this->withoutVite()->get(route('listings.index', ['q' => ' nayeon   love twice ']))
            ->assertOk()->assertSee('1 anuncio disponible');

        $this->assertSame([$match->id], $response->viewData('listings')->getCollection()->modelKeys());
    }

    public function test_group_filter_and_price_sort_apply_together(): void
    {
        $seller = User::factory()->create();
        $high = $this->publish($seller, 'Mina', 'Twice', 'Ready to Be', 12);
        $low = $this->publish($seller, 'Sana', 'Twice', 'Ready to Be', 4);
        $this->publish($seller, 'Yujin', 'IVE', 'Ive Mine', 6);
        $this->publish($seller, 'Hanni', 'NewJeans', 'Get Up', 5, sold: true);

        $this->withoutVite();
        $ascending = $this->get(route('listings.index', ['group' => 'Twice', 'sort' => 'price_asc']))->assertOk();
        $descending = $this->get(route('listings.index', ['group' => 'Twice', 'sort' => 'price_desc']))->assertOk();

        $this->assertSame([$low->id, $high->id], $ascending->viewData('listings')->getCollection()->modelKeys());
        $this->assertSame([$high->id, $low->id], $descending->viewData('listings')->getCollection()->modelKeys());
        $this->assertSame(['IVE', 'Twice'], $ascending->viewData('groups')->all());
    }

    public function test_no_results_and_search_wildcards_are_displayed_as_literal_text(): void
    {
        $this->publish(User::factory()->create(), 'Nayeon', 'Twice', 'Formula of Love', 10);

        $this->withoutVite()->get(route('listings.index', ['q' => '%_']))
            ->assertOk()->assertSee('No hay resultados')->assertDontSee('Nayeon');
    }

    public function test_pagination_keeps_the_search_group_and_sort(): void
    {
        $seller = User::factory()->create();
        foreach (range(1, 21) as $price) {
            $this->publish($seller, 'Nayeon', 'Twice', 'Formula of Love', $price);
        }

        $filters = ['q' => 'Nayeon', 'group' => 'Twice', 'sort' => 'price_asc'];
        $this->withoutVite()->get(route('listings.index', $filters))
            ->assertOk()->assertSee(route('listings.index', $filters + ['page' => 2]))
            ->assertSee('Siguiente')->assertSee('Mostrando');
        $lastPage = $this->get(route('listings.index', $filters + ['page' => 2]))->assertOk();
        $this->assertCount(1, $lastPage->viewData('listings'));
        $this->assertEquals(21, $lastPage->viewData('listings')->first()->price);
    }

    private function publish(User $seller, string $idol, string $group, string $album, int $price, bool $sold = false): Listing
    {
        $card = Photocard::create([
            'group_name' => $group,
            'idol_name' => $idol,
            'album_era' => $album,
            'rarity' => 'POB',
            'image_url' => 'https://example.test/card.jpg',
        ]);

        return Listing::create([
            'user_id' => $seller->id,
            'photocard_id' => $card->id,
            'price' => $price,
            'is_sold' => $sold,
        ]);
    }
}
