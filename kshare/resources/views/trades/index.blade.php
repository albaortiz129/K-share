@extends('layouts.app')

@section('titulo', 'Tradeos - K-Share')

@section('contenido')
    <section class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-3xl font-bold text-[#8f4659]">Tradeos</h1>
            <a href="{{ route('trades.create') }}"
                class="rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#743647]">
                Publicar intercambio
            </a>
        </div>

        @if (session('status'))
            <p role="status" class="mb-4 text-sm font-semibold text-[#8f4659]">{{ session('status') }}</p>
        @endif

        @if ($trades->isEmpty())
            <p class="border-y border-[#f1e5e8] py-8 text-[#5c4046]">Todav&iacute;a no hay intercambios activos.</p>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($trades as $trade)
                    <article class="min-w-0 rounded-lg border border-[#f1e5e8] bg-white p-3 text-[#3f3034]">
                        <div class="mb-3 flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                            <h2 class="min-w-0 text-sm font-semibold break-words">{{ '@' . $trade->username }}</h2>
                            <time datetime="{{ $trade->created_at->toDateString() }}" class="text-xs text-[#5c4046]">
                                {{ $trade->created_at->format('d/m/Y') }}
                            </time>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach (['have' => 'Ofrezco', 'want' => 'Busco'] as $side => $label)
                                <div class="min-w-0">
                                    <h3 class="mb-1.5 text-xs font-bold uppercase {{ $side === 'have' ? 'text-[#8f4659]' : 'text-[#28647a]' }}">
                                        {{ $label }}
                                    </h3>
                                    <div class="mb-2 grid aspect-[3/4] max-w-36 place-items-center overflow-hidden rounded-md bg-[#faf2f4]">
                                        @if ($trade->{$side . '_image'})
                                            <img src="{{ $trade->{$side . '_image'} }}" alt="{{ $trade->{$side . '_idol'} }}"
                                                class="h-full w-full object-contain" loading="lazy" referrerpolicy="no-referrer">
                                        @else
                                            <span class="px-2 text-center text-xs text-[#5c4046]">Sin foto</span>
                                        @endif
                                    </div>
                                    <p class="text-sm font-bold break-words">{{ $trade->{$side . '_idol'} }}</p>
                                    <p class="text-xs break-words">{{ $trade->{$side . '_group'} }} / {{ $trade->{$side . '_album'} }}</p>
                                    <p class="mt-1 text-xs font-medium break-words text-[#5c4046]">{{ $trade->{$side . '_rarity'} }}</p>
                                </div>
                            @endforeach
                        </div>
                        @if ($trade->description)
                            <p class="mt-3 border-t border-[#f1e5e8] pt-3 text-sm break-words whitespace-pre-line">{{ $trade->description }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif

        @if ($trades->hasPages())
            <div class="mt-6">{{ $trades->links() }}</div>
        @endif
    </section>
@endsection
