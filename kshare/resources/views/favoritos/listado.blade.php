@extends('plantillas.principal')

@section('titulo', 'Favoritos - K-Share')

@section('contenido')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-bold text-[#8f4659]">Favoritos</h1>
            <a href="{{ route('listings.index') }}" class="font-bold text-[#8f4659] underline">Ver anuncios</a>
        </div>

        @forelse ($listings as $listing)
            @php
                $card = $listing->photocard;
                $source = $card?->image_url;
                $thumbnail = $source && \Illuminate\Support\Str::startsWith($source, ['http://', 'https://', '/'])
                    ? $source
                    : asset($source ?: 'imagenes/logo.svg');
            @endphp
            <article class="grid grid-cols-[52px_minmax(0,1fr)_auto] items-center gap-3 border-b border-[#f1e5e8] py-3">
                <img src="{{ $thumbnail }}" alt="" loading="lazy"
                    class="h-16 w-[52px] rounded-md bg-[#fff0f4] object-cover">
                <div class="min-w-0">
                    <h2 class="font-bold break-words text-[#3f3034]">
                        <a href="{{ route('listings.show', $listing) }}" class="hover:underline">{{ $card?->idol_name ?? 'Photocard' }}</a>
                    </h2>
                    <p class="break-words text-[#5c4046]">{{ $card?->group_name }} &middot; {{ number_format($listing->price, 2, ',', '.') }} {{ $listing->currency }}</p>
                    <p class="mt-1 font-bold {{ $listing->is_sold ? 'text-[#5c4046]' : 'text-[#28647a]' }}">
                        {{ $listing->is_sold ? 'Vendido' : 'Disponible' }}
                    </p>
                </div>
                <x-boton-favorito :listing="$listing" :saved="true" />
            </article>
        @empty
            <p class="border-y border-[#f1e5e8] py-6 text-[#5c4046]">
                @if ($listings->total())
                    No hay favoritos en esta p&aacute;gina.
                @else
                    No has guardado ninguna photocard.
                @endif
            </p>
        @endforelse

        @if ($listings->hasPages())
            <div class="mt-6 paginacion-uniforme">{{ $listings->links() }}</div>
        @endif
    </section>
@endsection
