@extends('plantillas.principal')

@section('titulo', 'K-Share')

@section('contenido')
    <section class="banda-mercado border-b border-[#f1e5e8]" aria-labelledby="titulo-mercado">
        <div class="mx-auto grid max-w-[1200px] gap-6 px-4 py-8 sm:px-8 sm:py-11 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">
            <div class="min-w-0">
                <h1 id="titulo-mercado" class="titulo-pagina">Mercado de photocards</h1>
                <p class="mt-2 text-[#5c4046]">Encuentra la photocard de tu bias y completa tu colecci&oacute;n.</p>

                {{-- Comparte la busqueda y los resultados con la pagina de anuncios. --}}
                <form action="{{ route('listings.index') }}" method="GET" role="search" class="busqueda-mercado mt-5">
                    <label class="sr-only" for="buscar-mercado">Buscar photocards</label>
                    <input id="buscar-mercado" type="search" name="q" maxlength="100"
                        placeholder="Idol, grupo o &aacute;lbum" class="campo-mercado">
                    <button type="submit" class="boton-accion">
                        <span class="icono interfaz-buscar" aria-hidden="true"></span> Buscar
                    </button>
                </form>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('trades.index') }}" class="boton-accion boton-secundario">
                    <span class="icono interfaz-intercambiar" aria-hidden="true"></span> Empezar a intercambiar
                </a>
                <a href="{{ route('listings.create') }}" class="boton-accion">
                    <span class="icono interfaz-anadir" aria-hidden="true"></span> Crear anuncio
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1200px] px-4 py-8 sm:px-8 sm:py-11" aria-labelledby="titulo-novedades">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 id="titulo-novedades" class="titulo-seccion">Novedades</h2>
                <p class="mt-1 text-[#5c4046]">&Uacute;ltimos anuncios publicados</p>
            </div>
            <a href="{{ route('listings.index') }}" class="enlace-accion">
                Ver todos los anuncios <span class="icono interfaz-derecha" aria-hidden="true"></span>
            </a>
        </div>

        @if ($latestListings->isEmpty())
            <div class="estado-vacio">
                <span class="icono interfaz-cartas" aria-hidden="true"></span>
                <h3 class="font-bold">Todav&iacute;a no hay anuncios</h3>
                <p class="text-[#5c4046]">Publica la primera photocard del Mercado.</p>
                <a href="{{ route('listings.create') }}" class="boton-accion mt-2">Crear anuncio</a>
            </div>
        @else
            <div class="cuadricula-anuncios">
                @foreach ($latestListings as $listing)
                    <x-tarjeta-anuncio :listing="$listing" :novedad="true" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
