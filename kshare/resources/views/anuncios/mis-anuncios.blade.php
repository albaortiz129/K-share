@extends('plantillas.principal')

@section('titulo', 'Mis anuncios - K-Share')

@section('contenido')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <a href="{{ route('listings.index') }}" class="text-sm font-semibold text-[#8f4659] underline">Volver a anuncios</a>

        <div class="mt-3 mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-3xl font-bold text-[#8f4659]">Mis anuncios</h1>
            <a href="{{ route('listings.create') }}"
                class="rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#743647]">
                Crear anuncio
            </a>
        </div>

        @if (session('status'))
            <p role="status" class="mb-4 text-sm font-semibold text-[#8f4659]">{{ session('status') }}</p>
        @endif

        @forelse ($listings as $listing)
            @php
                $card = $listing->photocard;
                $source = $card?->image_url;
                $thumbnail = $source && \Illuminate\Support\Str::startsWith($source, ['http://', 'https://', '/'])
                    ? $source
                    : asset($source ?: 'imagenes/logo.svg');
            @endphp
            <article class="grid grid-cols-[52px_minmax(0,1fr)] items-center gap-x-3 gap-y-2 border-b border-[#f1e5e8] py-3 sm:grid-cols-[52px_minmax(0,1fr)_auto]">
                <img src="{{ $thumbnail }}" alt="" loading="lazy"
                    class="h-16 w-[52px] rounded-md bg-[#fff0f4] object-cover">
                <div class="min-w-0">
                    <h2 class="text-sm font-bold break-words text-[#3f3034]">
                        <a href="{{ route('listings.show', $listing) }}" class="hover:underline">{{ $card?->idol_name ?? 'Photocard' }}</a>
                    </h2>
                    <p class="text-sm break-words text-[#5c4046]">{{ $card?->group_name }} &middot; {{ number_format($listing->price, 2) }} {{ $listing->currency }}</p>
                    <p class="mt-1 text-xs font-semibold {{ $listing->is_sold ? 'text-[#5c4046]' : 'text-[#28647a]' }}">
                        {{ $listing->is_sold ? 'Vendido' : 'Disponible' }}
                    </p>
                </div>

                <div class="col-start-2 flex flex-wrap items-center gap-3 sm:col-start-3">
                    <a href="{{ route('listings.edit', $listing) }}" class="text-sm font-semibold text-[#8f4659] underline">
                        Editar<span class="sr-only"> {{ $card?->idol_name ?? 'photocard' }}</span>
                    </a>
                    <form action="{{ route('listings.availability', $listing) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        {{-- Enviamos el estado deseado, no una orden de invertir el estado. --}}
                        <input type="hidden" name="is_sold" value="{{ $listing->is_sold ? '0' : '1' }}">
                        <button type="submit"
                            class="rounded-full border border-[#8f4659] px-3 py-2 text-xs font-semibold text-[#8f4659] hover:bg-[#fff0f4]">
                            {{ $listing->is_sold ? 'Volver a poner disponible' : 'Marcar como vendido' }}
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <p class="border-y border-[#f1e5e8] py-6 text-sm text-[#5c4046]">Todav&iacute;a no has publicado ning&uacute;n anuncio.</p>
        @endforelse

        @if ($listings->hasPages())
            <div class="mt-6">{{ $listings->links() }}</div>
        @endif
    </section>
@endsection
