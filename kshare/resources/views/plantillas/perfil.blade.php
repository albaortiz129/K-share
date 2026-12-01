@extends('plantillas.principal')

@section('contenido')
    <section class="mx-auto max-w-5xl px-4 py-8 text-[#3f3034] sm:px-6 sm:py-12">
        <nav aria-label="Mi perfil" class="mb-6 flex flex-wrap gap-x-5 gap-y-1 border-b border-[#f1e5e8]">
            @foreach (['profile.index' => 'Resumen', 'profile.edit' => 'Editar perfil', 'profile.security' => 'Seguridad'] as $ruta => $texto)
                <a href="{{ route($ruta) }}" @if (request()->routeIs($ruta)) aria-current="page" @endif
                    class="border-b-2 px-1 py-3 text-sm hover:text-[#8f4659] {{ request()->routeIs($ruta) ? 'border-[#8f4659] font-bold text-[#8f4659]' : 'border-transparent font-medium text-[#5c4046]' }}">
                    {{ $texto }}
                </a>
            @endforeach
        </nav>

        @if (session('status'))
            <p role="status" class="mb-4 text-sm font-semibold text-[#8f4659]">{{ session('status') }}</p>
        @endif

        @yield('contenido_perfil')
    </section>
@endsection
