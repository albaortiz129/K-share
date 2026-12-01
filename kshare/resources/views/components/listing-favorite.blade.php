@props(['listing', 'saved' => false])

@php($label = $saved ? 'Quitar de favoritos' : 'Guardar en favoritos')

<div {{ $attributes->class('inline-flex') }}>
    @auth
        <form action="{{ route('favorites.update', $listing) }}" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="saved" value="{{ $saved ? '0' : '1' }}">
            <button type="submit" aria-label="{{ $label }}" title="{{ $label }}"
                class="grid size-8 cursor-pointer place-items-center rounded-full border border-[#f1e5e8] bg-white text-xl leading-none text-[#8f4659] hover:bg-[#fff0f4]">
                <span aria-hidden="true">
                    @if ($saved)
                        &hearts;
                    @else
                        &#9825;
                    @endif
                </span>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" aria-label="Iniciar sesi&oacute;n para guardar en favoritos" title="Iniciar sesi&oacute;n para guardar en favoritos"
            class="grid size-8 place-items-center rounded-full border border-[#f1e5e8] bg-white text-xl leading-none text-[#8f4659] hover:bg-[#fff0f4]">
            <span aria-hidden="true">&#9825;</span>
        </a>
    @endauth
</div>
