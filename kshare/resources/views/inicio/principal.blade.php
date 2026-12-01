{{-- Pagina principal / mercado --}}
@extends('plantillas.principal')

@section('titulo', 'K-Share')

@section('contenido')
    {{-- Contenedor general del inicio. Aqui se define el fondo y el color principal. --}}
    <section style="color: #8f4659; background-color: #fff8fa;">
        <div class="mx-auto max-w-[1200px] px-4 pt-12 pb-10 sm:px-8 sm:pt-[70px]">

            {{-- Hero: primera parte que ve el usuario al entrar en la web. --}}
            <div style="max-width: 600px;">
                <h1 style="font-size: 38px; font-weight: 700; line-height: 1.2; margin-bottom: 20px;">Intercambia y
                    encuentra esa
                    photocard de tu bias</h1>
                <p style="font-size: 16px; line-height: 1.5; color: #5c4046;">El lugar soñado de toda Kpoper, intercambia,
                    compra, vende y termina de
                    coleccionar todas las photocards que llevas tiempo buscando</p>

                {{-- Botones principales del hero. --}}
                <div style="margin-top: 25px;">
                    {{-- Lleva a la pagina de tradeos para ver/intercambiar cartas. --}}
                    <a href="{{ route('trades.index') }}"
                        style="display: inline-block; background-color: #8f4659; color: #ffffff; padding: 12px 24px; border-radius: 50px; text-decoration: none; font-size: 15px; font-weight: 600; margin-right: 12px;">
                        Empezar a intercambiar
                    </a>

                    {{-- Lleva al formulario para crear un anuncio. --}}
                    <a href="{{ route('listings.create') }}"
                        style="display: inline-block; background-color: #ECE8E9; color: #8f4659; padding: 12px 24px; border-radius: 50px; text-decoration: none; font-size: 15px; font-weight: 600; border: 2px solid #ffb6c8;">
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
                        <h2 style="font-size: 32px; font-weight: 800; line-height: 1.1; margin: 0 0 8px;">Novedades</h2>
                        <p style="font-size: 15px; color: #3f3034; margin: 0;">Últimos anuncios publicados</p>
                    </div>

                    {{-- Enlace a la pagina completa de anuncios. --}}
                    <a href="{{ route('listings.index') }}"
                        style="display: inline-flex; align-items: center; gap: 8px; color: #8f4659; font-size: 14px; font-weight: 800; text-decoration: none; background-color: #fffafb; border: 1px solid #f1d9e1; border-radius: 999px; padding: 10px 16px; box-shadow: 0 10px 22px rgba(143, 70, 89, 0.08);">
                        Ver todo &rarr;
                    </a>
                </div>

                {{-- Si no hay anuncios en la base de datos, se muestra este estado vacio. --}}
                @if ($latestListings->isEmpty())
                    <div
                        style="border: 2px dashed #ffb6c8; border-radius: 28px; background-color: #fffafb; padding: 48px 24px; text-align: center; color: #8f4659;">
                        <h3 style="font-size: 22px; font-weight: 800; margin: 0 0 8px;">Todavia no hay anuncios</h3>
                        <p style="font-size: 15px; color: #5c4046; margin: 0 0 22px;">Cuando alguien publique una photocard,
                            aparecera aqui.</p>
                        <a href="{{ route('listings.create') }}"
                            style="display: inline-block; background-color: #8f4659; color: #ffffff; padding: 12px 24px; border-radius: 50px; text-decoration: none; font-size: 15px; font-weight: 700;">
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