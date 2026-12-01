@extends('plantillas.principal')

@section('titulo', $managing ? 'Mis intercambios - K-Share' : 'Tradeos - K-Share')

@section('contenido')
    <section class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-3xl font-bold text-[#8f4659]">{{ $managing ? 'Mis intercambios' : 'Tradeos' }}</h1>
            <div class="flex flex-wrap items-center gap-3">
                @auth
                    <a href="{{ route($managing ? 'trades.index' : 'trades.mine') }}"
                        class="rounded-full border border-[#8f4659] px-4 py-2.5 text-sm font-semibold text-[#8f4659] hover:bg-[#fff0f4]">
                        {{ $managing ? 'Ver tradeos' : 'Mis intercambios' }}
                    </a>
                @endauth
                <a href="{{ route('trades.create') }}"
                    class="rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#743647]">
                    Publicar intercambio
                </a>
            </div>
        </div>

        @if (session('status'))
            <p role="status" class="mb-4 text-sm font-semibold text-[#8f4659]">{{ session('status') }}</p>
        @endif

        @if ($trades->isEmpty())
            <p class="border-y border-[#f1e5e8] py-8 text-[#5c4046]">
                @if ($trades->total() > 0)
                    No hay intercambios en esta p&aacute;gina.
                @elseif ($managing)
                    Todav&iacute;a no has publicado ning&uacute;n intercambio.
                @else
                    Todav&iacute;a no hay intercambios activos.
                @endif
            </p>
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
                        @if ($managing)
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-[#f1e5e8] pt-3">
                                <span class="text-xs font-bold {{ $trade->is_active ? 'text-[#28647a]' : 'text-[#5c4046]' }}">
                                    {{ $trade->is_active ? 'Abierto' : 'Cerrado' }}
                                </span>
                                <form action="{{ route('trades.availability', $trade) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_active" value="{{ $trade->is_active ? '0' : '1' }}">
                                    <button type="submit"
                                        class="rounded-full border border-[#8f4659] px-4 py-2 text-xs font-semibold text-[#8f4659] hover:bg-[#fff0f4]">
                                        {{ $trade->is_active ? 'Cerrar intercambio' : 'Reabrir intercambio' }}
                                    </button>
                                </form>
                            </div>
                        @elseif (auth()->id() !== (int) $trade->user_id)
                            <a href="{{ route('messages.show', $trade->user_id) }}"
                                class="mt-3 inline-flex rounded-full bg-[#8f4659] px-4 py-2 text-xs font-semibold text-white hover:bg-[#743647]">
                                Contactar
                            </a>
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
