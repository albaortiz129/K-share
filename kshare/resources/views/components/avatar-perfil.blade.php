@props(['user'])

@php($foto = $user->profile_image ? asset('storage/' . $user->profile_image) : null)

<div {{ $attributes->class('grid size-24 shrink-0 place-items-center overflow-hidden rounded-full border border-[#f1dfe5] bg-[#fce6ed]') }}>
    @if ($foto)
        <img src="{{ $foto }}" alt="" class="h-full w-full object-cover">
    @else
        <img src="{{ asset('imagenes/perfil.svg') }}" alt="" class="size-10 object-contain">
    @endif
</div>
