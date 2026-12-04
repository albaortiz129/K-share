@props(['href', 'label', 'imagen', 'active' => false, 'badge' => null])

{{-- El nombre accesible y la pista al pasar el raton sustituyen al texto visible. --}}
<a href="{{ $href }}" aria-label="{{ $badge ? $label . ', ' . $badge . ' sin leer' : $label }}" title="{{ $label }}"
    @if ($badge !== null) data-unread-icon="{{ $label }}" @endif
    @if ($active) aria-current="page" @endif
    class="icono-cabecera relative grid size-10 shrink-0 place-items-center rounded-full {{ $active ? 'bg-[#fce6ed]' : '' }}">
    <img src="{{ asset('imagenes/' . $imagen) }}" alt="" width="20" height="20" class="size-5 object-contain">
    @if ($badge !== null)
        <span data-unread-badge aria-hidden="true" @if (! $badge) hidden @endif class="aviso-no-leidos">
            {{ $badge > 99 ? '99+' : $badge }}
        </span>
    @endif
</a>
