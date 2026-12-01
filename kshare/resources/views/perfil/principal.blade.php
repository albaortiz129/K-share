@extends('plantillas.principal')

@section('titulo', 'Mi perfil - K-Share')

@section('contenido')
    @php($user = auth()->user())

    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-3xl font-bold text-[#8f4659]">Mi perfil</h1>
            <a href="{{ route('profile.edit') }}"
                class="rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#743647]">Editar perfil</a>
        </div>

        @if (session('status'))
            <p role="status" class="mb-4 text-sm font-semibold text-[#8f4659]">{{ session('status') }}</p>
        @endif

        <div class="border-y border-[#f1e5e8] py-5">
            <p class="text-xl font-bold break-words text-[#3f3034]">{{ $user->name }}</p>
            <p class="mt-1 text-sm font-semibold break-words text-[#8f4659]">{{ '@' . $user->username }}</p>
            <dl class="mt-4 text-sm break-words text-[#5c4046]">
                @if ($user->bio)
                    <dt class="font-semibold">Biograf&iacute;a</dt>
                    <dd class="mb-3 whitespace-pre-line">{{ $user->bio }}</dd>
                @endif
                @if ($user->location)
                    <dt class="font-semibold">Ubicaci&oacute;n</dt>
                    <dd class="mb-3">{{ $user->location }}</dd>
                @endif
                <dt class="font-semibold">Correo</dt>
                <dd>{{ $user->email }}</dd>
            </dl>
        </div>

        <nav aria-label="Mis publicaciones" class="mt-5 flex flex-wrap gap-3">
            <a href="{{ route('listings.mine') }}"
                class="rounded-full border border-[#8f4659] px-4 py-2.5 text-sm font-semibold text-[#8f4659] hover:bg-[#fff0f4]">Mis anuncios</a>
            <a href="{{ route('trades.mine') }}"
                class="rounded-full border border-[#8f4659] px-4 py-2.5 text-sm font-semibold text-[#8f4659] hover:bg-[#fff0f4]">Mis intercambios</a>
        </nav>
    </section>
@endsection
