@props(['listing', 'saved' => false, 'imagen' => null])

@php
    $label = $saved ? 'Quitar de favoritos' : 'Guardar en favoritos';
    $estado = $saved ? 'bg-[#fce6ed] ring-2 ring-[#8f4659]' : 'bg-white hover:bg-[#fff0f4]';
    $clases = 'grid place-items-center rounded-full text-[#8f4659] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8f4659] '
        . ($imagen ? 'group size-10' : 'size-8 border border-[#f1e5e8] text-xl leading-none ' . $estado);
    // El SVG ya dibuja el borde; solo cambiamos el relleno segun el estado.
    $relleno = $saved ? 'bg-[#f6c4d2] ring-2 ring-[#8f4659]' : 'bg-white shadow-sm group-hover:bg-[#fff0f4]';
@endphp

<div {{ $attributes->class('inline-flex') }}>
    @auth
        <form action="{{ route('favorites.update', $listing) }}" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="saved" value="{{ $saved ? '0' : '1' }}">
            <button type="submit" aria-label="{{ $label }}" title="{{ $label }}"
                class="cursor-pointer {{ $clases }}">
                @if ($imagen)
                    <img src="{{ asset('imagenes/' . $imagen) }}" alt="" width="26" height="26"
                        class="block size-[26px] rounded-full object-contain {{ $relleno }}">
                @elseif ($saved)
                    <span aria-hidden="true">&hearts;</span>
                @else
                    <span aria-hidden="true">&#9825;</span>
                @endif
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" aria-label="Iniciar sesi&oacute;n para guardar en favoritos" title="Iniciar sesi&oacute;n para guardar en favoritos"
            class="{{ $clases }}">
            @if ($imagen)
                <img src="{{ asset('imagenes/' . $imagen) }}" alt="" width="26" height="26"
                    class="block size-[26px] rounded-full object-contain {{ $relleno }}">
            @else
                <span aria-hidden="true">&#9825;</span>
            @endif
        </a>
    @endauth
</div>
