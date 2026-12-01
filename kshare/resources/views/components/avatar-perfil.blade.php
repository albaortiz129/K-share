@props(['user'])

@php($foto = $user->profile_image ? asset('storage/' . $user->profile_image) : null)

<div {{ $attributes->class('grid max-w-full shrink-0 place-items-center') }}>
    @if ($foto)
        <img src="{{ $foto }}" alt="Foto de perfil" width="128" height="128"
            class="size-32 rounded-full border border-[#f1dfe5] object-cover">
    @else
        <img src="{{ asset('imagenes/logo.svg') }}" alt="K-Share" class="block h-auto w-56 max-w-full object-contain">
    @endif
</div>
