<?php

namespace App\Utilidades;

use App\Models\Message;
use Illuminate\Database\Eloquent\Builder;

class MensajesSinLeer
{
    public static function forUser(int $userId): Builder
    {
        return Message::query()->where('receiver_id', $userId)->where('is_read', false);
    }
}
