@extends('plantillas.principal')

@section('contenido')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14">
        <nav aria-label="Ayuda" class="mb-6 flex flex-wrap gap-x-4 gap-y-2 border-b border-[#f1e5e8] pb-3 text-sm text-[#8f4659]">
            @foreach (['nosotros' => 'Sobre nosotros', 'faq' => 'Preguntas frecuentes', 'contacto' => 'Contacto'] as $name => $label)
                <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif
                    class="hover:underline {{ request()->routeIs($name) ? 'font-bold underline' : 'font-medium' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="text-[#3f3034]">
            @yield('contenido_ayuda')
        </div>
    </section>
@endsection
