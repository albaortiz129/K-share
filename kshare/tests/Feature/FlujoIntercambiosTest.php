<?php

namespace Tests\Feature;

use App\Models\Trade;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlujoIntercambiosTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_the_feed_but_cannot_publish(): void
    {
        $this->withoutVite()->get(route('trades.index'))->assertOk()->assertSee('no hay intercambios activos');
        $this->get(route('trades.create'))->assertRedirect(route('login'));
        $this->post(route('trades.store'), $this->tradeData())->assertRedirect(route('login'));
        $this->assertDatabaseCount('trades', 0);
    }

    public function test_a_user_can_publish_a_trade_without_a_photo_of_the_wanted_card(): void
    {
        $user = User::factory()->create();

        $this->withoutVite()->actingAs($user)->get(route('trades.create'))->assertOk();
        $this->post(route('trades.store'), $this->tradeData())
            ->assertRedirect(route('trades.index'))
            ->assertSessionHas('status', 'Intercambio publicado.');

        $trade = Trade::sole();
        $this->assertSame($user->id, $trade->user_id);
        $this->assertDatabaseHas('photocards', ['id' => $trade->have_card_id, 'idol_name' => 'Nayeon']);
        $this->assertDatabaseHas('photocards', ['id' => $trade->want_card_id, 'idol_name' => 'Mina', 'image_url' => '']);

        $this->get(route('trades.index'))->assertOk()->assertSeeInOrder([
            '@' . $user->username, 'Ofrezco', 'Nayeon', 'Busco', 'Sin foto', 'Mina',
        ]);

        $trade->is_active = false;
        $trade->save();
        $this->get(route('trades.index'))->assertOk()->assertDontSee('Nayeon');
    }

    public function test_invalid_wanted_card_leaves_the_database_unchanged(): void
    {
        $data = $this->tradeData();
        unset($data['want']['idol_name']);

        $this->actingAs(User::factory()->create())
            ->post(route('trades.store'), $data)
            ->assertSessionHasErrors('want.idol_name');

        $this->assertDatabaseCount('photocards', 0);
        $this->assertDatabaseCount('trades', 0);
    }

    public function test_only_owner_can_close_and_reopen_a_trade_and_closed_trades_stay_in_management(): void
    {
        [$owner, $other] = User::factory()->count(2)->create()->all();
        $this->get(route('trades.mine'))->assertRedirect(route('login'));
        $this->withoutVite()->actingAs($owner)->post(route('trades.store'), $this->tradeData())
            ->assertRedirect(route('trades.index'));
        $trade = Trade::sole();

        $this->actingAs($other)->get(route('trades.mine'))->assertOk()->assertDontSee('Nayeon');
        $this->patch(route('trades.availability', $trade), ['is_active' => '0'])->assertForbidden();

        $this->actingAs($owner)->get(route('trades.mine'))->assertOk()->assertSee('Cerrar intercambio');
        $this->patch(route('trades.availability', $trade), ['is_active' => '0'])
            ->assertRedirect(route('trades.mine'));
        $this->assertDatabaseHas('trades', ['id' => $trade->id, 'is_active' => false]);
        $this->get(route('trades.index'))->assertOk()->assertDontSee('Nayeon');
        $this->get(route('trades.mine'))->assertOk()->assertSee('Nayeon')->assertSee('Reabrir intercambio');

        $this->patch(route('trades.availability', $trade), ['is_active' => '1'])
            ->assertRedirect(route('trades.mine'));
        $this->get(route('trades.index'))->assertOk()->assertSee('Nayeon');
        $this->assertDatabaseCount('trades', 1);
        $this->assertDatabaseCount('photocards', 2);
    }

    private function tradeData(): array
    {
        return [
            'have' => [
                'group_name' => 'Twice',
                'idol_name' => 'Nayeon',
                'album_era' => 'Formula of Love',
                'rarity' => 'POB',
                'image_url' => 'https://example.test/nayeon.jpg',
            ],
            'want' => [
                'group_name' => 'Twice',
                'idol_name' => 'Mina',
                'album_era' => 'Ready to Be',
                'rarity' => 'Album',
            ],
            'description' => 'Prefiero envio con seguimiento.',
            'user_id' => 999,
        ];
    }
}
