<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use App\Utilidades\FavoritosAnuncios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControladorFavoritos extends Controller
{
    public function index(Request $request)
    {
        $savedCards = FavoritosAnuncios::forUser($request->user()->id)
            ->select('photocard_id')->selectRaw('MAX(id) as last_saved')
            ->groupBy('photocard_id');

        $listings = Listing::with('photocard')
            ->joinSub($savedCards, 'saved', 'saved.photocard_id', '=', 'listings.photocard_id')
            ->orderByDesc('saved.last_saved')->orderByDesc('listings.id')
            ->paginate(20, ['listings.*']);

        return view('favoritos.listado', compact('listings'));
    }

    public function update(Request $request, Listing $listing)
    {
        $request->validate(['saved' => ['required', 'boolean']]);
        $userId = $request->user()->id;
        $cardId = $listing->photocard_id;
        $saved = $request->boolean('saved');

        DB::transaction(function () use ($userId, $cardId, $saved) {
            // Serializa cambios del mismo usuario: dos clics no duplican el favorito.
            User::query()->lockForUpdate()->findOrFail($userId);
            $favorite = FavoritosAnuncios::forUser($userId)->where('photocard_id', $cardId);

            if (! $saved) {
                $favorite->delete();
            } elseif (! $favorite->exists()) {
                $now = now();
                $favorite->insert([
                    'user_id' => $userId,
                    'photocard_id' => $cardId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        return back(fallback: route('favorites.index'));
    }
}
