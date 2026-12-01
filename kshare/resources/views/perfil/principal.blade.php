@extends('plantillas.perfil')

@section('titulo', 'Mi perfil - K-Share')

@section('contenido_perfil')
    <h1 class="font-bold text-[#8f4659]">Mi perfil</h1>

    <div class="mt-6 grid items-center gap-4 border-y border-[#f1e5e8] py-5 sm:grid-cols-[auto_minmax(0,1fr)]">
        <x-avatar-perfil :user="$user" />
        <div class="min-w-0">
            <h2 class="font-bold break-words">{{ $user->name }}</h2>
            <p class="mt-1 font-bold break-words text-[#8f4659]">{{ '@' . $user->username }}</p>
            @if ($user->location)
                <p class="mt-2 break-words text-[#5c4046]">{{ $user->location }}</p>
            @endif
            @if ($user->created_at)
                <p class="mt-2 text-[#5c4046]">
                    Miembro desde <time datetime="{{ $user->created_at->toDateString() }}">{{ $user->created_at->format('d/m/Y') }}</time>
                </p>
            @endif
        </div>
    </div>

    <section class="border-b border-[#f1e5e8] py-6" aria-labelledby="biografia-perfil">
        <h2 id="biografia-perfil" class="font-bold text-[#8f4659]">Biograf&iacute;a</h2>
        @if ($user->bio)
            <p class="mt-2 break-words whitespace-pre-line text-[#5c4046]">{{ $user->bio }}</p>
        @else
            <p class="mt-2 text-[#5c4046]">Sin biograf&iacute;a.</p>
        @endif
    </section>

    <section class="mt-6" aria-labelledby="actividad-perfil">
        <h2 id="actividad-perfil" class="font-bold text-[#8f4659]">Mi actividad</h2>
        <ul class="mt-3 grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ($actividad as $dato)
                <li class="min-w-0">
                    <a href="{{ route($dato['ruta']) }}" class="block h-full rounded-lg border border-[#f1e5e8] px-3 py-3 hover:bg-[#fff0f4]">
                        <strong class="block font-bold break-words text-[#8f4659]">{{ $dato['total'] }}</strong>
                        <span class="block break-words text-[#5c4046]">{{ $dato['nombre'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
