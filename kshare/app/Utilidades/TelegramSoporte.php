<?php

namespace App\Utilidades;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TelegramSoporte
{
    public function enviarAviso(string $texto): bool
    {
        $chat = (string) config('services.support.telegram_chat_id');

        return preg_match('/\A-?[0-9]+\z/', $chat) === 1
            && $this->peticion('sendMessage', ['chat_id' => $chat, 'text' => $texto]) !== null;
    }

    public function chatsDeConfiguracion(): ?array
    {
        $datos = $this->peticion('getUpdates', ['timeout' => 0, 'limit' => 100]);

        if ($datos === null) {
            return null;
        }

        // Solo devolvemos los IDs de los chats privados que enviaron la palabra de configuracion.
        return collect($datos['result'] ?? [])
            ->filter(fn ($evento) => data_get($evento, 'message.chat.type') === 'private'
                && data_get($evento, 'message.text') === 'kshare')
            ->map(fn ($evento) => (string) data_get($evento, 'message.chat.id'))
            ->filter(fn ($id) => preg_match('/\A[0-9]+\z/', $id) === 1)
            ->unique()->values()->all();
    }

    private function peticion(string $metodo, array $datos): ?array
    {
        $token = (string) config('services.support.telegram_token');
        if (! preg_match('/\A[0-9]+:[A-Za-z0-9_-]+\z/', $token)) {
            return null;
        }

        try {
            $respuesta = Http::acceptJson()->connectTimeout(2)->timeout(5)->withoutRedirecting()
                ->post("https://api.telegram.org/bot{$token}/{$metodo}", $datos);

            if ($respuesta->successful() && $respuesta->json('ok') === true) {
                return $respuesta->json();
            }

            Log::warning('Telegram no confirmo la peticion de soporte.', ['estado_http' => $respuesta->status()]);
        } catch (Throwable) {
            // Una excepcion del cliente puede incluir el token en la URL; no se registra.
            Log::warning('No se pudo contactar con Telegram para soporte.');
        }

        return null;
    }
}
