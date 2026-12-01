@extends('plantillas.perfil')

@section('titulo', 'Mi perfil - K-Share')

@section('contenido_perfil')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl font-bold text-[#8f4659]">Mi perfil</h1>
        <a href="{{ route('profile.edit') }}"
            class="rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#743647]">Editar perfil</a>
    </div>

    <div class="mt-6 grid items-center gap-4 border-y border-[#f1e5e8] py-5 sm:grid-cols-[auto_minmax(0,1fr)]">
        <x-avatar-perfil :user="$user" />
        <div class="min-w-0">
            <h2 class="text-xl font-bold break-words">{{ $user->name }}</h2>
            <p class="mt-1 text-sm font-semibold break-words text-[#8f4659]">{{ '@' . $user->username }}</p>
            @if ($user->location)
                <p class="mt-2 text-sm break-words text-[#5c4046]">{{ $user->location }}</p>
            @endif
        </div>
    </div>

    <section class="mt-7" aria-labelledby="actividad-perfil">
        <h2 id="actividad-perfil" class="text-lg font-bold text-[#8f4659]">Mi actividad</h2>
        <ul class="mt-3 grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ($actividad as $dato)
                <li class="min-w-0">
                    <a href="{{ route($dato['ruta']) }}" class="block h-full rounded-lg border border-[#f1e5e8] px-3 py-3 hover:bg-[#fff0f4]">
                        <strong class="block text-xl font-bold break-words text-[#8f4659] tabular-nums">{{ $dato['total'] }}</strong>
                        <span class="block text-sm break-words text-[#5c4046]">{{ $dato['nombre'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <div class="mt-7 grid gap-6 border-t border-[#f1e5e8] pt-5 md:grid-cols-2">
        <section>
            <h2 class="text-lg font-bold text-[#8f4659]">Biograf&iacute;a</h2>
            @if ($user->bio)
                <p class="mt-2 text-sm break-words whitespace-pre-line text-[#5c4046]">{{ $user->bio }}</p>
            @else
                <p class="mt-2 text-sm text-[#5c4046]">Sin biograf&iacute;a.</p>
            @endif
        </section>
        <section>
            <h2 class="text-lg font-bold text-[#8f4659]">Cuenta</h2>
            <dl class="mt-2 text-sm break-words text-[#5c4046]">
                <dt class="font-bold">Correo de acceso</dt>
                <dd>{{ $user->email }}</dd>
                @if ($user->created_at)
                    <dt class="mt-3 font-bold">Fecha de registro</dt>
                    <dd><time datetime="{{ $user->created_at->toDateString() }}">{{ $user->created_at->format('d/m/Y') }}</time></dd>
                @endif
            </dl>
            <a href="{{ route('profile.security') }}" class="mt-3 inline-block text-sm font-bold text-[#8f4659] underline">
                Cambiar contrase&ntilde;a
            </a>
        </section>
    </div>
@endsection
