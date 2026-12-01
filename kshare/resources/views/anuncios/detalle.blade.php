{{-- Detalle de un anuncio concreto --}}
@extends('plantillas.principal')

@section('titulo', 'Detalle del anuncio - K-Share')

@section('contenido')
    @php
        // Datos relacionados con el anuncio.
        $card = $listing->photocard;
        $image = $card?->image_url;
        $imageSrc = $image && \Illuminate\Support\Str::startsWith($image, ['http://', 'https://', '/'])
            ? $image
            : ($image ? asset($image) : asset('imagenes/logo.svg'));
    @endphp

    <section class="bg-[#fff8fa] px-4 py-8 text-[#8f4659] sm:px-6 sm:py-12">
        <div class="mx-auto max-w-[1050px]">
            <a href="{{ route('listings.index') }}"
                class="mb-5 inline-flex text-sm font-bold text-[#8f4659] hover:underline">
                &larr; Volver a anuncios
            </a>

            <article class="grid items-start gap-6 md:grid-cols-[minmax(0,420px)_minmax(0,1fr)] md:gap-8">
                {{-- La foto no se recorta, para que se pueda ver la carta entera. --}}
                <div class="aspect-[4/5] w-full max-w-[420px] justify-self-center overflow-hidden rounded-lg bg-[#f6eff1] md:justify-self-start">
                    <img src="{{ $imageSrc }}" alt="{{ $card?->idol_name ?? 'Photocard' }}"
                        class="block h-full w-full object-contain">
                </div>

                {{-- Informacion completa del anuncio. --}}
                <div class="min-w-0">
                    @if ($card?->rarity)
                        <span class="inline-block max-w-full rounded-full bg-[#fce6ed] px-3 py-1.5 text-xs font-bold break-words uppercase">
                            {{ $card->rarity }}
                        </span>
                    @endif

                    <h1 class="mt-3 text-3xl leading-tight font-bold break-words text-[#1f171a] md:text-4xl">
                        {{ $card?->idol_name ?? 'Photocard' }}
                    </h1>

                    <p class="mt-2 break-words text-[#5c4046]">
                        {{ $card?->group_name ?? 'K-Share' }} &middot; {{ $card?->album_era ?? 'Era sin indicar' }}
                    </p>

                    <strong class="mt-4 block text-2xl font-bold break-words">
                        {{ number_format($listing->price, 2) }} {{ $listing->currency }}
                    </strong>

                    @if ($listing->description)
                        <div class="mt-5 border-y border-[#f1e5e8] py-4">
                            <h2 class="mb-1 text-sm font-bold">Descripci&oacute;n</h2>
                            <p class="text-sm break-words whitespace-pre-line text-[#5c4046]">
                                {{ $listing->description }}
                            </p>
                        </div>
                    @endif

                    <p class="mt-4 text-sm break-words text-[#5c4046]">
                        Publicado por {{ $listing->user?->username ?? 'usuario' }}
                    </p>

                    @if ($listing->is_sold)
                        <p class="mt-3 text-sm font-bold text-[#5c4046]">Vendido</p>
                    @endif

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        @if (auth()->id() === (int) $listing->user_id)
                            <a href="{{ route('listings.mine') }}" class="text-sm font-bold text-[#8f4659] underline">
                                Mis anuncios
                            </a>
                        @elseif (! $listing->is_sold && $listing->user && strcasecmp($listing->user->email, 'demo@kshare.test') !== 0)
                            <a href="{{ route('messages.show', $listing->user) }}"
                                class="inline-flex rounded-full bg-[#8f4659] px-7 py-3.5 text-sm font-bold text-white hover:bg-[#743647]">
                                Contactar
                            </a>
                        @endif
                        <x-boton-favorito :listing="$listing" :saved="$isSaved" />
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
