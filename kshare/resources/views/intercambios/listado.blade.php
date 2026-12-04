@extends('plantillas.principal')

@section('titulo', $managing ? 'Mis intercambios - K-Share' : 'Tradeos - K-Share')

@section('contenido')
    <section class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="titulo-pagina">{{ $managing ? 'Mis intercambios' : 'Tradeos' }}</h1>
            <div class="flex flex-wrap items-center gap-3">
                @auth
                    <a href="{{ route($managing ? 'trades.index' : 'trades.mine') }}"
                        class="boton-accion boton-secundario">
                        {{ $managing ? 'Ver tradeos' : 'Mis intercambios' }}
                    </a>
                @endauth
                <a href="{{ route('trades.create') }}"
                    class="boton-accion">
                    <span class="icono interfaz-anadir" aria-hidden="true"></span> Publicar intercambio
                </a>
            </div>
        </div>

        @if (session('status'))
            <p role="status" class="mb-4 font-bold text-[#8f4659]">{{ session('status') }}</p>
        @endif

        @if ($trades->isEmpty())
            <p class="border-y border-[#f1e5e8] py-8 text-[#5c4046]">
                @if ($trades->total()> 0)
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
                            <h2 class="min-w-0 font-bold break-words">{{ '@' . $trade->username }}</h2>
                            <time datetime="{{ $trade->created_at->toDateString() }}" class="text-[#5c4046]">
                                {{ $trade->created_at->format('d/m/Y') }}
                            </time>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach (['have' => 'Ofrezco', 'want' => 'Busco'] as $side => $label)
                                <div class="min-w-0">
                                    <h3 class="mb-2 w-fit rounded-sm px-2 py-0.5 font-bold {{ $side === 'have' ? 'bg-[#fce6ed] text-[#743647]' : 'bg-[#e2f2f6] text-[#245567]' }}">
                                        {{ $label }}
                                    </h3>
                                    <div class="mb-2 grid aspect-[3/4] place-items-center overflow-hidden rounded-md {{ $side === 'have' ? 'bg-[#faf2f4]' : 'bg-[#eff7fa]' }}">
                                        @if ($trade->{$side . '_image'})
                                            <img src="{{ $trade->{$side . '_image'} }}" alt="{{ $trade->{$side . '_idol'} }}"
                                                class="h-full w-full object-contain" loading="lazy" referrerpolicy="no-referrer">
                                        @else
                                            <span class="px-2 text-center text-[#5c4046]">Sin foto</span>
                                        @endif
                                    </div>
                                    <p class="font-bold break-words">{{ $trade->{$side . '_idol'} }}</p>
                                    <p class="break-words">{{ $trade->{$side . '_group'} }} / {{ $trade->{$side . '_album'} }}</p>
                                    <p class="mt-1 font-normal break-words text-[#5c4046]">{{ $trade->{$side . '_rarity'} }}</p>
                                </div>
                            @endforeach
                        </div>
                        @if ($trade->description)
                            <p class="mt-3 border-t border-[#f1e5e8] pt-3 break-words whitespace-pre-line">{{ $trade->description }}</p>
                        @endif
                        @if ($managing)
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-[#f1e5e8] pt-3">
                                <span class="font-bold {{ $trade->is_active ? 'text-[#28647a]' : 'text-[#5c4046]' }}">
                                    {{ $trade->is_active ? 'Abierto' : 'Cerrado' }}
                                </span>
                                <form action="{{ route('trades.availability', $trade) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_active" value="{{ $trade->is_active ? '0' : '1' }}">
                                    <button type="submit"
                                        class="boton-accion">
                                        {{ $trade->is_active ? 'Cerrar intercambio' : 'Reabrir intercambio' }}
                                    </button>
                                </form>
                            </div>
                        @elseif (auth()->id() !== (int) $trade->user_id)
                            <a href="{{ route('messages.show', $trade->user_id) }}"
                                class="mt-3 boton-accion">
                                Contactar
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif

        @if ($trades->hasPages())
            <div class="mt-6 paginacion-uniforme">{{ $trades->links() }}</div>
        @endif
    </section>
@endsection
