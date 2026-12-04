{{-- Pagina de anuncios --}}
@extends('plantillas.principal')

@section('titulo', 'Anuncios - K-Share')

@section('contenido')
    <section class="px-4 py-8 text-[#8f4659] sm:px-8 sm:py-12">
        <div class="mx-auto max-w-[1200px]">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="titulo-pagina">Anuncios</h1>
                    <p class="mt-2 text-[#5c4046]">Photocards que la comunidad tiene a la venta.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('listings.mine') }}"
                            class="boton-accion boton-secundario">
                            Mis anuncios
                        </a>
                    @endauth
                    <a href="{{ route('listings.create') }}"
                        class="boton-accion">
                        <span class="icono interfaz-anadir" aria-hidden="true"></span> Crear anuncio
                    </a>
                </div>
            </div>

            {{-- Los filtros viajan en la URL y se conservan al cambiar de pagina. --}}
            <form action="{{ route('listings.index') }}" method="GET" role="search"
                class="mb-6 grid items-end gap-3 border-y border-[#f1e5e8] py-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
                <label class="grid min-w-0 gap-1 font-bold">
                    Buscar photocards
                    <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Idol, grupo o &aacute;lbum"
                        class="campo-mercado">
                </label>
                <label class="grid min-w-0 gap-1 font-bold">
                    Grupo
                    <select name="group" class="campo-mercado">
                        <option value="">Todos los grupos</option>
                        @foreach ($groups as $option)
                            <option value="{{ $option }}" @selected($group === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid min-w-0 gap-1 font-bold">
                    Ordenar por
                    <select name="sort" class="campo-mercado">
                        <option value="recent" @selected($sort === 'recent')>M&aacute;s recientes</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Menor precio</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Mayor precio</option>
                    </select>
                </label>
                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="boton-accion">
                        <span class="icono interfaz-buscar" aria-hidden="true"></span> Buscar
                    </button>
                    @if ($filters)
                        <a href="{{ route('listings.index') }}" class="boton-accion boton-secundario">Limpiar</a>
                    @endif
                </div>
            </form>

            @if ($listings->isEmpty() && $listings->total()> 0)
                <p class="text-[#5c4046]">No hay anuncios en esta p&aacute;gina.</p>
            @elseif ($listings->isEmpty() && ($search !== '' || $group !== ''))
                <div class="border-b border-[#f1e5e8] pb-6">
                    <h2 class="font-bold">No hay resultados</h2>
                    <p class="mt-1 text-[#5c4046]">Prueba con otros filtros o busca otra photocard.</p>
                </div>
            @elseif ($listings->isEmpty())
                <div class="estado-vacio">
                    <span class="icono interfaz-cartas" aria-hidden="true"></span>
                    <h2 class="font-bold">Todav&iacute;a no hay anuncios</h2>
                    <p class="text-[#5c4046]">Publica la primera photocard del Mercado.</p>
                    <a href="{{ route('listings.create') }}"
                        class="boton-accion mt-2">
                        Crear anuncio
                    </a>
                </div>
            @else
                <p class="mb-4 text-[#5c4046]">
                    {{ $listings->total() }} {{ $listings->total() === 1 ? 'anuncio disponible' : 'anuncios disponibles' }}
                </p>
                <div class="cuadricula-anuncios">
                    @foreach ($listings as $listing)
                        <x-tarjeta-anuncio :listing="$listing" />
                    @endforeach
                </div>
            @endif
            @if ($listings->hasPages())
                <div class="mt-8 paginacion-uniforme">{{ $listings->links() }}</div>
            @endif
        </div>
    </section>
@endsection
