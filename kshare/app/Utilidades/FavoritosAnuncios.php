<?php

namespace App\Utilidades;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class FavoritosAnuncios
{
    public static function forUser(int $userId): Builder
    {
        return DB::table('wishlists')->where('user_id', $userId);
    }

    public static function annotate(EloquentBuilder $listings, ?int $userId): EloquentBuilder
    {
        if ($userId === null) {
            return $listings;
        }

        // El estado de todos los corazones sale de la consulta del listado.
        return $listings->addSelect([
            'favorite_id' => self::forUser($userId)
                ->whereColumn('wishlists.photocard_id', 'listings.photocard_id')
                ->select('wishlists.id')->limit(1),
        ]);
    }
}
