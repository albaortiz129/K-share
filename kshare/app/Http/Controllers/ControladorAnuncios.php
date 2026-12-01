<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Photocard;
use App\Utilidades\FavoritosAnuncios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class ControladorAnuncios extends Controller
{
    /**
     * Muestra la pagina principal de anuncios.
     */
    public function index(Request $request)
    {
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(Str::squish($term), 100, '') : '';
        $sort = match ($request->query('sort')) {
            'price_asc' => 'price_asc',
            'price_desc' => 'price_desc',
            default => 'recent',
        };

        $available = Listing::query()->where('is_sold', false);
        $groups = Photocard::query()
            ->whereIn('id', (clone $available)->select('photocard_id'))
            ->where('group_name', '<>', '')
            ->distinct()->orderBy('group_name')->pluck('group_name');
        $group = $request->query('group');
        $group = is_string($group) && $groups->containsStrict($group) ? $group : '';

        $query = FavoritosAnuncios::annotate($available->with(['photocard', 'user']), $request->user()?->id);

        if ($search !== '' || $group !== '') {
            $query->whereHas('photocard', function ($cards) use ($search, $group) {
                if ($group !== '') {
                    $cards->where('group_name', $group);
                }

                if ($search === '') {
                    return;
                }

                // Cada palabra debe aparecer en alguno de los campos de la misma carta.
                foreach (explode(' ', $search) as $word) {
                    // Trata % y _ como texto, no como comodines de la consulta.
                    $pattern = '%' . strtr($word, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
                    $cards->where(function ($matches) use ($pattern) {
                        $matches->whereRaw("idol_name LIKE ? ESCAPE '!'", [$pattern])
                            ->orWhereRaw("group_name LIKE ? ESCAPE '!'", [$pattern])
                            ->orWhereRaw("album_era LIKE ? ESCAPE '!'", [$pattern]);
                    });
                }
            });
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $filters = array_filter([
            'q' => $search,
            'group' => $group,
            'sort' => $sort === 'recent' ? '' : $sort,
        ], fn ($value) => $value !== '');

        $listings = $query->orderByDesc('id')->paginate(20)->appends($filters);

        return view('anuncios.listado', compact('listings', 'search', 'group', 'groups', 'sort', 'filters'));
    }

    /**
     * Muestra el formulario para crear un anuncio.
     */
    public function create()
    {
        return view('anuncios.crear');
    }

    /**
     * Incluye los anuncios vendidos para que su autor pueda recuperarlos.
     */
    public function mine(Request $request)
    {
        $listings = Listing::with('photocard')
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->paginate(12);

        return view('anuncios.mis-anuncios', compact('listings'));
    }

    public function updateAvailability(Request $request, Listing $listing)
    {
        $this->ensureOwner($request, $listing);

        $request->validate([
            'is_sold' => ['required', 'boolean'],
        ]);

        $isSold = $request->boolean('is_sold');
        $listing->is_sold = $isSold;
        $listing->save();

        return redirect()->route('listings.mine')->with(
            'status',
            $isSold ? 'Anuncio marcado como vendido.' : 'El anuncio vuelve a estar disponible.',
        );
    }

    /**
     * Guarda un anuncio nuevo.
     *
     * Primero crea la photocard y despues crea el anuncio asociado
     * a esa photocard, con el usuario que ha iniciado sesion.
     */
    public function store(Request $request)
    {
        $this->saveListing($request);

        return redirect()->route('home');
    }

    private function saveListing(Request $request, ?Listing $listing = null): void
    {
        $rules = [
            // Al editar, ambos campos vacios conservan la foto actual.
            'image' => ['bail', 'nullable', 'prohibits:image_url', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_url' => ['bail', 'nullable', 'url:http,https', 'max:255'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'between:0,999999.99'],
            'description' => ['nullable', 'string'],
        ];

        if ($listing === null) {
            $rules['image_url'][] = 'required_without:image';
            $rules += array_fill_keys(['group_name', 'idol_name', 'rarity', 'album_era'], ['required', 'string', 'max:255']);
        }

        $validated = $request->validate($rules, [
            'image.prohibits' => 'Adjunta una imagen o pega su enlace, pero no ambas cosas.',
            'image.image' => 'El archivo debe ser una imagen JPG, PNG o WebP.',
            'image.mimes' => 'El archivo debe ser una imagen JPG, PNG o WebP.',
            'image.max' => 'La imagen no puede superar los 5 MB.',
            'image.uploaded' => 'No se pudo subir la imagen. Comprueba el archivo y vuelve a intentarlo.',
            'image_url.required_without' => 'Adjunta una imagen o pega su enlace.',
            'image_url.url' => "El enlace de la imagen debe empezar por http:// o https:// y ser una URL v\u{00E1}lida.",
            'image_url.max' => 'El enlace de la imagen no puede superar los 255 caracteres.',
            'price.decimal' => "El precio admite como m\u{00E1}ximo dos decimales.",
            'price.between' => 'El precio debe estar entre 0 y 999.999,99.',
        ]);

        $uploadedPath = $request->file('image')?->store('photocards', 'public');

        if ($uploadedPath === false) {
            throw ValidationException::withMessages([
                'image' => 'No se pudo guardar la imagen. Vuelve a intentarlo.',
            ]);
        }

        // La ruta publica y las URL externas se guardan en la misma columna.
        $imageSource = $uploadedPath === null ? ($validated['image_url'] ?? null) : 'storage/' . $uploadedPath;

        try {
            DB::transaction(function () use ($validated, $request, $imageSource, $listing) {
                $details = [
                    'price' => $validated['price'],
                    'description' => $validated['description'] ?? null,
                ];

                if ($listing !== null) {
                    if ($imageSource !== null) {
                        $listing->photocard->update(['image_url' => $imageSource]);
                    }

                    // La edicion no cambia el autor ni el estado de la venta.
                    $listing->update($details);

                    return;
                }

                $photocard = Photocard::create([
                    'group_name' => $validated['group_name'],
                    'idol_name' => $validated['idol_name'],
                    'rarity' => $validated['rarity'],
                    'album_era' => $validated['album_era'],
                    'image_url' => $imageSource,
                ]);

                Listing::create($details + [
                    'user_id' => $request->user()->id,
                    'photocard_id' => $photocard->id,
                    'currency' => 'EUR',
                    'is_sold' => false,
                ]);
            });
        } catch (Throwable $exception) {
            // La transaccion revierte la base de datos, no el archivo del disco.
            if ($uploadedPath !== null) {
                Storage::disk('public')->delete($uploadedPath);
            }

            throw $exception;
        }
    }

    /**
     * Muestra el detalle de un anuncio concreto.
     *
     * Laravel recibe el id de la URL /listings/{listing} y busca
     * automaticamente el Listing correspondiente.
     */
    public function show(Request $request, Listing $listing)
    {
        // Carga la photocard y el usuario para poder mostrarlos en la vista.
        $listing->load(['photocard', 'user']);

        $userId = $request->user()?->id;
        $isSaved = $userId !== null && FavoritosAnuncios::forUser($userId)
            ->where('photocard_id', $listing->photocard_id)->exists();

        return view('anuncios.detalle', compact('listing', 'isSaved'));
    }

    /**
     * Abre el formulario de edicion para el autor del anuncio.
     */
    public function edit(Request $request, Listing $listing)
    {
        $this->ensureOwner($request, $listing);
        $listing->load('photocard');

        return view('anuncios.editar', compact('listing'));
    }

    /**
     * Modifica los datos sin publicar otro anuncio.
     */
    public function update(Request $request, Listing $listing)
    {
        $this->ensureOwner($request, $listing);
        $this->saveListing($request, $listing);

        return redirect()->route('listings.mine')->with('status', 'Cambios guardados.');
    }

    private function ensureOwner(Request $request, Listing $listing): void
    {
        // Ocultar un boton no sustituye la comprobacion en el servidor.
        abort_unless($request->user()->id === (int) $listing->user_id, 403);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Listing $listing)
    {
        //
    }
}
