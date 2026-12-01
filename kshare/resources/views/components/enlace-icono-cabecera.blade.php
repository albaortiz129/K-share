@props(['href', 'label', 'imagen', 'active' => false, 'badge' => null])

{{-- El nombre accesible y la pista al pasar el raton sustituyen al texto visible. --}}
<a href="{{ $href }}" aria-label="{{ $badge ? $label . ', ' . $badge . ' sin leer' : $label }}" title="{{ $label }}"
    @if ($badge !== null) data-unread-icon="{{ $label }}" @endif
    @if ($active) aria-current="page" @endif
    class="relative grid size-9 shrink-0 place-items-center rounded-full text-[#8f4659] outline-offset-2 transition-colors hover:bg-[#fce6ed] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#8f4659] {{ $active ? 'bg-[#fce6ed]' : '' }}">
    <img src="{{ asset('imagenes/' . $imagen) }}" alt="" width="20" height="20" class="size-5 object-contain">
    @if ($badge !== null)
        <span data-unread-badge aria-hidden="true" @if (! $badge) hidden @endif
            class="absolute -top-1 -right-1 grid h-4 min-w-4 place-items-center rounded-full bg-[#8f4659] px-0.5 text-[9px] leading-none font-bold text-white ring-1 ring-[#fffafb]">
            {{ $badge > 99 ? '99+' : $badge }}
        </span>
    @endif
</a>
