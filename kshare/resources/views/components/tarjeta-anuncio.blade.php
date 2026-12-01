@props(['listing', 'novedad' => false])

@php
    $carta = $listing->photocard;
    $imagen = $carta?->image_url;
    $foto = $imagen && \Illuminate\Support\Str::startsWith($imagen, ['http://', 'https://', '/'])
        ? $imagen
        : asset($imagen ?: 'imagenes/logo.svg');
    $enlace = route('listings.show', $listing);
    $titulo = $carta?->idol_name ?? 'Photocard';
    $encabezado = $novedad ? 'h3' : 'h2';
@endphp

<article class="flex min-w-0 flex-col rounded-lg border border-[#f1dfe5] bg-white p-2 shadow-sm transition-shadow hover:shadow-md sm:p-2.5">
    {{-- El enlace de la foto no contiene el boton de favoritos. --}}
    <div class="relative">
        <a href="{{ $enlace }}" class="block aspect-[4/5] overflow-hidden rounded-md bg-[#f6eff1]">
            <img src="{{ $foto }}" alt="{{ $titulo }}" loading="lazy"
                class="block h-full w-full object-contain">
        </a>
        <x-boton-favorito :listing="$listing" :saved="(bool) $listing->favorite_id" imagen="fav_anuncios.svg" class="absolute top-1 right-1" />
    </div>

    <div class="flex grow flex-col px-1 pt-2.5 pb-1">
        <{{ $encabezado }} class="text-[17px] leading-tight font-bold break-words text-[#1f171a]">
            <a href="{{ $enlace }}" class="line-clamp-2 hover:underline">{{ $titulo }}</a>
        </{{ $encabezado }}>
        <p class="mt-1 line-clamp-2 text-[13px] leading-snug break-words text-[#5c4046]">
            {{ $carta?->group_name ?? 'K-Share' }} &middot; {{ $carta?->album_era ?? 'Era sin indicar' }}
        </p>

        @if (! $novedad && $listing->description)
            <p class="mt-2 line-clamp-2 text-[13px] leading-snug break-words text-[#5c4046]">{{ $listing->description }}</p>
        @endif

        <div class="mt-auto flex flex-wrap items-baseline justify-between gap-x-2 gap-y-1 pt-3">
            <strong class="min-w-0 text-lg leading-tight font-bold break-words text-[#8f4659] tabular-nums">
                {{ number_format($listing->price, 2) }} <span class="text-xs">{{ $listing->currency }}</span>
            </strong>
            @if ($carta?->rarity)
                <span class="max-w-full truncate rounded-full bg-[#fce6ed] px-2 py-0.5 text-xs leading-tight font-semibold text-[#743647]"
                    title="{{ $carta->rarity }}">{{ $carta->rarity }}</span>
            @endif
        </div>

        @if (! $novedad)
            <p class="mt-2 line-clamp-2 border-t border-[#f1e5e8] pt-2 text-[13px] leading-snug break-words text-[#5c4046]">
                Publicado por {{ $listing->user?->username ?? 'usuario' }}
            </p>
        @endif
    </div>
</article>
