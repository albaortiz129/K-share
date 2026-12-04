<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatSoporteTest extends TestCase
{
    use RefreshDatabase;

    private const URL_TELEGRAM = 'https://api.telegram.org/bot123:token_de_prueba/sendMessage';

    public function test_the_widget_requires_an_account_to_send_or_read_consultations(): void
    {
        $this->withoutVite()->get(route('home'))->assertOk()->assertSee('Soporte de K-Share');
        $this->getJson(route('support.chat'))->assertUnauthorized();
        $this->postJson(route('support.send'), ['content' => 'Hola'])->assertUnauthorized();
    }

    public function test_consultation_is_saved_and_immediately_notifies_telegram_without_private_details(): void
    {
        Http::preventStrayRequests()->fake([self::URL_TELEGRAM => Http::response(['ok' => true])]);
        [$admin, $usuario, $otro] = User::factory()->count(3)->create()->all();
        $this->configurarTelegram($admin);

        $this->actingAs($usuario)->postJson(route('support.send'), [
            'content' => 'Necesito ayuda con mi anuncio.',
            'receiver_id' => $otro->id,
        ])->assertCreated()->assertJson(['texto' => 'Necesito ayuda con mi anuncio.', 'propio' => true]);
        $this->assertDatabaseHas('messages', [
            'sender_id' => $usuario->id,
            'receiver_id' => $admin->id,
            'content' => 'Necesito ayuda con mi anuncio.',
        ]);
        Http::assertSent(fn (Request $aviso) => $aviso->url() === self::URL_TELEGRAM
            && $aviso->data() === ['chat_id' => '123456789', 'text' => 'Nueva consulta en K-Share']);

        $this->withoutVite()->actingAs($admin)->get(route('messages.index'))->assertOk()
            ->assertSee('Necesito ayuda con mi anuncio.');
        $this->post(route('messages.store', $usuario), ['content' => 'Ya lo reviso.'])->assertRedirect();
        $this->actingAs($usuario)->getJson(route('support.chat'))->assertOk()
            ->assertJsonPath('mensajes.1.texto', 'Ya lo reviso.')
            ->assertJsonPath('mensajes.1.propio', false);
        $this->actingAs($otro)->getJson(route('support.chat'))->assertOk()->assertJsonPath('mensajes', []);
        Http::assertSentCount(1);
    }

    public function test_unconfigured_support_does_not_accept_messages(): void
    {
        Http::preventStrayRequests()->fake();
        config(['services.support.admin_id' => null]);

        $this->actingAs(User::factory()->create())->postJson(route('support.send'), ['content' => 'Hola'])
            ->assertServiceUnavailable();
        $this->assertDatabaseCount('messages', 0);
        Http::assertNothingSent();
    }

    public function test_telegram_failure_does_not_lose_the_consultation(): void
    {
        [$admin, $usuario] = User::factory()->count(2)->create()->all();
        $this->configurarTelegram($admin);
        Http::preventStrayRequests()->fake([self::URL_TELEGRAM => Http::failedConnection()]);

        $this->actingAs($usuario)->postJson(route('support.send'), ['content' => 'Consulta guardada.'])->assertCreated();
        $this->assertDatabaseHas('messages', ['receiver_id' => $admin->id, 'content' => 'Consulta guardada.']);
    }

    public function test_setup_command_only_displays_private_chat_ids_matching_the_setup_message(): void
    {
        $admin = User::factory()->create(['username' => 'alba']);
        $this->configurarTelegram($admin);
        Http::preventStrayRequests()->fake([
            'https://api.telegram.org/bot123:token_de_prueba/getUpdates' => Http::response([
                'ok' => true,
                'result' => [
                    ['message' => ['chat' => ['type' => 'private', 'id' => 999], 'text' => 'otro mensaje']],
                    ['message' => ['chat' => ['type' => 'group', 'id' => -5], 'text' => 'kshare']],
                    ['message' => ['chat' => ['type' => 'private', 'id' => 123456789], 'text' => 'kshare']],
                ],
            ]),
        ]);
        $this->artisan('soporte:telegram', ['usuario' => '@alba'])
            ->expectsOutput('SUPPORT_ADMIN_USER_ID=' . $admin->id)
            ->expectsOutput('SUPPORT_TELEGRAM_CHAT_ID=123456789')
            ->doesntExpectOutput('SUPPORT_TELEGRAM_CHAT_ID=999')
            ->doesntExpectOutput('SUPPORT_TELEGRAM_CHAT_ID=-5')
            ->assertSuccessful();
    }

    public function test_setup_command_can_send_a_test_without_creating_a_consultation(): void
    {
        $admin = User::factory()->create(['username' => 'alba']);
        $this->configurarTelegram($admin);
        Http::preventStrayRequests()->fake([self::URL_TELEGRAM => Http::response(['ok' => true])]);
        $this->artisan('soporte:telegram', ['usuario' => 'alba', '--probar' => true])
            ->expectsOutput('Telegram ha aceptado el aviso de prueba.')
            ->assertSuccessful();
        Http::assertSent(fn (Request $aviso) => $aviso['text'] === 'Aviso de prueba de K-Share');
        $this->assertDatabaseCount('messages', 0);
    }

    private function configurarTelegram(User $admin): void
    {
        config([
            'services.support.admin_id' => $admin->id,
            'services.support.telegram_token' => '123:token_de_prueba',
            'services.support.telegram_chat_id' => '123456789',
        ]);
    }
}
