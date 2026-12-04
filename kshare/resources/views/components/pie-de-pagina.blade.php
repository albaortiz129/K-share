{{-- Pie de pagina --}}
<footer class="shrink-0 border-t border-[#f1e5e8] bg-marco px-5 pt-7 pb-16 text-[#3f3034] sm:py-8">
    <div class="mx-auto flex max-w-[1200px] flex-col items-center text-center">
        {{-- Logo --}}
        <a href="{{ url('/') }}" class="inline-flex" aria-label="Ir al inicio de K-Share">
            <img src="{{ asset('imagenes/logo.svg') }}" alt="K-Share" class="h-auto w-[120px] object-contain">
        </a>

        {{-- Enlaces --}}
        <nav class="mt-3 flex flex-wrap items-center justify-center gap-x-5 gap-y-2" aria-label="Enlaces del pie de p&aacute;gina">
            <a href="{{ route('nosotros') }}" class="enlace-accion">Sobre nosotros</a>
            <a href="{{ route('faq') }}" class="enlace-accion">Preguntas frecuentes</a>
            <a href="{{ route('contacto') }}" class="enlace-accion">Contacto</a>
        </nav>

        {{-- Copyright --}}
        <p class="mt-3 text-sm text-[#66535a]">
            &copy; {{ date('Y') }} K-Share. Todos los derechos reservados.
        </p>
    </div>
</footer>
