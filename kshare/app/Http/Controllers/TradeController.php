<?php

namespace App\Http\Controllers;

use App\Models\Photocard;
use App\Models\Trade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TradeController extends Controller
{
    /**
     * Muestra los intercambios activos con ambas cartas y su autor.
     */
    public function index()
    {
        $trades = Trade::query()
            ->join('users', 'users.id', '=', 'trades.user_id')
            ->join('photocards as have', 'have.id', '=', 'trades.have_card_id')
            ->join('photocards as want', 'want.id', '=', 'trades.want_card_id')
            ->where('trades.is_active', true)
            ->latest('trades.created_at')
            ->orderByDesc('trades.id')
            ->paginate(12, [
                'trades.id', 'trades.description', 'trades.created_at', 'users.username',
                'have.group_name as have_group', 'have.idol_name as have_idol',
                'have.album_era as have_album', 'have.rarity as have_rarity', 'have.image_url as have_image',
                'want.group_name as want_group', 'want.idol_name as want_idol',
                'want.album_era as want_album', 'want.rarity as want_rarity', 'want.image_url as want_image',
            ]);

        return view('trades.index', compact('trades'));
    }

    /**
     * Abre el formulario de intercambio.
     */
    public function create()
    {
        return view('trades.create');
    }

    /**
     * Guarda las dos cartas y el intercambio como una sola operacion.
     */
    public function store(Request $request)
    {
        $rules = ['description' => ['nullable', 'string', 'max:1500']];

        foreach (['have', 'want'] as $side) {
            $rules[$side] = ['required', 'array:group_name,idol_name,album_era,rarity,image_url'];
            foreach (['group_name', 'idol_name', 'album_era', 'rarity'] as $field) {
                $rules["$side.$field"] = ['required', 'string', 'max:100'];
            }
            $rules["$side.image_url"] = [$side === 'have' ? 'required' : 'nullable', 'url:http,https', 'max:255'];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $request) {
            $have = Photocard::create($validated['have']);
            // La tabla exige un texto; una cadena vacia indica que no hay foto.
            $want = Photocard::create(array_replace($validated['want'], [
                'image_url' => $validated['want']['image_url'] ?? '',
            ]));

            $trade = new Trade;
            $trade->user_id = $request->user()->id;
            $trade->have_card_id = $have->id;
            $trade->want_card_id = $want->id;
            $trade->description = $validated['description'] ?? null;
            $trade->save();
        });

        return redirect()->route('trades.index')->with('status', 'Intercambio publicado.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Trade $trade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trade $trade)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trade $trade)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trade $trade)
    {
        //
    }
}
