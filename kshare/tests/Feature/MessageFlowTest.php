<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_open_or_send_messages(): void
    {
        $recipient = User::factory()->create();

        $this->get(route('messages.index'))->assertRedirect(route('login'));
        $this->get(route('messages.show', $recipient))->assertRedirect(route('login'));
        $this->post(route('messages.store', $recipient), ['content' => 'Hola'])
            ->assertRedirect(route('login'));
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_both_participants_can_send_replies_and_find_the_conversation(): void
    {
        [$first, $second] = User::factory()->count(2)->create()->all();
        $this->withoutVite()->actingAs($first);
        $this->get(route('messages.index'))->assertOk()->assertSee('no tienes conversaciones');
        $this->get(route('messages.show', $second))->assertOk()->assertSee('no hay mensajes');

        $this->post(route('messages.store', $second), [
            'content' => 'Te interesa el intercambio?',
            'sender_id' => $second->id,
            'receiver_id' => $first->id,
        ])->assertRedirect(route('messages.show', $second));

        $message = Message::sole();
        $this->assertSame($first->id, $message->sender_id);
        $this->assertSame($second->id, $message->receiver_id);

        $this->actingAs($second)->get(route('messages.index'))
            ->assertOk()->assertSee('@' . $first->username)->assertSee('Te interesa el intercambio?');
        $this->post(route('messages.store', $first), ['content' => 'Si, podemos acordar el envio.'])
            ->assertRedirect(route('messages.show', $first));

        $this->actingAs($first)->get(route('messages.show', $second))
            ->assertOk()->assertSeeInOrder(['Te interesa el intercambio?', 'Si, podemos acordar el envio.']);
        $this->get(route('messages.index'))->assertOk()
            ->assertSee('@' . $second->username)->assertSee('Si, podemos acordar el envio.')
            ->assertDontSee('Te interesa el intercambio?');
    }

    public function test_a_third_account_does_not_see_another_pairs_messages(): void
    {
        [$first, $second, $other] = User::factory()->count(3)->create()->all();
        $this->actingAs($first)->post(route('messages.store', $second), ['content' => 'Mensaje privado']);
        $this->actingAs($other)->post(route('messages.store', $second), ['content' => 'Mi conversacion']);

        $this->withoutVite()->get(route('messages.index'))
            ->assertOk()->assertSee('Mi conversacion')->assertDontSee('Mensaje privado');
        $this->get(route('messages.show', $second))
            ->assertOk()->assertSee('Mi conversacion')->assertDontSee('Mensaje privado');
    }

    public function test_blank_messages_and_messages_to_self_are_rejected(): void
    {
        [$first, $second] = User::factory()->count(2)->create()->all();
        $this->actingAs($first)->post(route('messages.store', $second), ['content' => '   '])
            ->assertSessionHasErrors('content');
        $this->post(route('messages.store', $first), ['content' => 'Hola'])->assertNotFound();
        $this->assertDatabaseCount('messages', 0);
    }
}
