{{-- Pagina principal / mercado --}}
@extends('plantillas.principal')

@section('titulo', 'K-Share')

@section('contenido')
    {{-- Contenedor general del inicio. Aqui se define el fondo y el color principal. --}}
    <section class="text-[#8f4659]">
        <div class="mx-auto max-w-[1200px] px-4 pt-12 pb-10 sm:px-8 sm:pt-[70px]">

            {{-- Hero: primera parte que ve el usuario al entrar en la web. --}}
            <div style="max-width: 600px;">
                <h1 style="font-weight: 700; margin-bottom: 20px;">Intercambia y
                    encuentra esa
                    photocard de tu bias</h1>
                <p style="color: #5c4046;">Intercambia, compra o vende photocards de K-pop y completa tu colecci&oacute;n.</p>

                {{-- Botones principales del hero. --}}
                <div class="mt-6 flex flex-wrap gap-3">
                    {{-- Lleva a la pagina de tradeos para ver/intercambiar cartas. --}}
                    <a href="{{ route('trades.index') }}"
                        class="boton-accion">
                        Empezar a intercambiar
                    </a>

                    {{-- Lleva al formulario para crear un anuncio. --}}
                    <a href="{{ route('listings.create') }}"
                        class="boton-accion">
                        Crea tu propio anuncio
                    </a>
                </div>
            </div>

            {{-- Novedades: muestra los ultimos anuncios publicados por los usuarios. --}}
            <section style="margin-top: 120px;">
                {{-- Cabecera de la seccion de novedades. --}}
                <div
                    style="display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 36px;">
                    <div>
                        <h2 style="font-weight: 700; margin: 0 0 8px;">Novedades</h2>
                        <p style="color: #3f3034; margin: 0;">&Uacute;ltimos anuncios publicados</p>
                    </div>

                    {{-- Enlace a la pagina completa de anuncios. --}}
                    <a href="{{ route('listings.index') }}"
                        class="boton-accion">
                        Ver todo &rarr;
                    </a>
                </div>

                {{-- Si no hay anuncios en la base de datos, se muestra este estado vacio. --}}
                @if ($latestListings->isEmpty())
                    <div
                        style="border: 2px dashed #ffb6c8; border-radius: 28px; background-color: #fffafb; padding: 48px 24px; text-align: center; color: #8f4659;">
                        <h3 style="font-weight: 700; margin: 0 0 8px;">Todav&iacute;a no hay anuncios</h3>
                        <p style="color: #5c4046; margin: 0 0 22px;">Cuando alguien publique una photocard,
                            aparecer&aacute; aqu&iacute;.</p>
                        <a href="{{ route('listings.create') }}"
                            class="boton-accion">
                            Crear anuncio
                        </a>
                    </div>
                @else
                    <div class="cuadricula-anuncios">
                        @foreach ($latestListings as $listing)
                            <x-tarjeta-anuncio :listing="$listing" :novedad="true" />
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </section>
@endsection
