@props(['href', 'label', 'active' => false])

{{-- El nombre accesible y la pista al pasar el raton sustituyen al texto visible. --}}
<a href="{{ $href }}" aria-label="{{ $label }}" title="{{ $label }}"
    @if ($active) aria-current="page" @endif
    class="grid size-9 shrink-0 place-items-center rounded-full text-[#8f4659] outline-offset-2 transition-colors hover:bg-[#fce6ed] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#8f4659] {{ $active ? 'bg-[#fce6ed]' : '' }}">
    <svg aria-hidden="true" focusable="false" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        {{ $slot }}
    </svg>
</a>
