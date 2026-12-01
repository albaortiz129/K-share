{{-- Pagina de anuncios --}}
@extends('plantillas.principal')

@section('titulo', 'Anuncios - K-Share')

@section('contenido')
    <section class="bg-[#fff8fa] px-4 py-8 text-[#8f4659] sm:px-8 sm:py-12">
        <div class="mx-auto max-w-[1200px]">
            {{-- Cabecera de la pagina de anuncios. --}}
            <div style="display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 34px;">
                <div>
                    <h1 class="mb-2 text-3xl leading-tight font-bold sm:text-4xl">Anuncios</h1>
                    <p style="font-size: 16px; color: #5c4046; margin: 0;">Todas las photocards publicadas por la comunidad.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('listings.mine') }}"
                            class="rounded-full border border-[#8f4659] px-4 py-2.5 text-sm font-bold text-[#8f4659] hover:bg-[#fff0f4]">
                            Mis anuncios
                        </a>
                    @endauth
                    <a href="{{ route('listings.create') }}"
                        style="display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; background-color: #8f4659; color: #ffffff; padding: 13px 24px; text-decoration: none; font-size: 15px; font-weight: 800; box-shadow: 0 14px 26px rgba(143, 70, 89, 0.20);">
                        Crear anuncio
                    </a>
                </div>
            </div>

            {{-- Los filtros viajan en la URL y se conservan al cambiar de pagina. --}}
            <form action="{{ route('listings.index') }}" method="GET" role="search"
                class="mb-6 grid items-end gap-3 border-y border-[#f1e5e8] py-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
                <label class="grid min-w-0 gap-1 text-sm font-bold">
                    Buscar photocards
                    <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Idol, grupo o &aacute;lbum"
                        class="h-10 w-full rounded-md border border-[#c99eaa] bg-white px-3 font-normal text-[#3f3034]">
                </label>
                <label class="grid min-w-0 gap-1 text-sm font-bold">
                    Grupo
                    <select name="group" class="h-10 w-full rounded-md border border-[#c99eaa] bg-white px-2 font-normal text-[#3f3034]">
                        <option value="">Todos los grupos</option>
                        @foreach ($groups as $option)
                            <option value="{{ $option }}" @selected($group === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid min-w-0 gap-1 text-sm font-bold">
                    Ordenar por
                    <select name="sort" class="h-10 w-full rounded-md border border-[#c99eaa] bg-white px-2 font-normal text-[#3f3034]">
                        <option value="recent" @selected($sort === 'recent')>M&aacute;s recientes</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Menor precio</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Mayor precio</option>
                    </select>
                </label>
                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit"
                        class="min-h-10 rounded-full bg-[#8f4659] px-4 py-2 text-sm font-bold text-white hover:bg-[#743647]">Buscar</button>
                    @if ($filters)
                        <a href="{{ route('listings.index') }}" class="text-sm font-bold text-[#8f4659] underline">Limpiar</a>
                    @endif
                </div>
            </form>

            @if ($listings->isEmpty() && $listings->total() > 0)
                <p class="text-sm text-[#5c4046]">No hay anuncios en esta p&aacute;gina.</p>
            @elseif ($listings->isEmpty() && ($search !== '' || $group !== ''))
                <div class="border-b border-[#f1e5e8] pb-6">
                    <h2 class="text-xl font-bold">No hay resultados</h2>
                    <p class="mt-1 text-sm text-[#5c4046]">Prueba con otros filtros o busca otra photocard.</p>
                </div>
            @elseif ($listings->isEmpty())
                <div style="border: 2px dashed #ffb6c8; border-radius: 30px; background-color: #fffafb; padding: 58px 26px; text-align: center; box-shadow: 0 18px 35px rgba(143, 70, 89, 0.08);">
                    <h2 style="font-size: 26px; font-weight: 900; margin: 0 0 10px;">Todavia no hay anuncios</h2>
                    <p style="font-size: 15px; color: #5c4046; margin: 0 0 24px;">Publica la primera photocard y aparecera aqui.</p>
                    <a href="{{ route('listings.create') }}"
                        style="display: inline-flex; border-radius: 999px; background-color: #8f4659; color: #ffffff; padding: 12px 24px; text-decoration: none; font-size: 15px; font-weight: 800;">
                        Crear anuncio
                    </a>
                </div>
            @else
                <p class="mb-4 text-sm text-[#5c4046]">
                    {{ $listings->total() }} {{ $listings->total() === 1 ? 'anuncio disponible' : 'anuncios disponibles' }}
                </p>
                <div class="cuadricula-anuncios">
                    @foreach ($listings as $listing)
                        <x-tarjeta-anuncio :listing="$listing" />
                    @endforeach
                </div>
            @endif
            @if ($listings->hasPages())
                <div class="mt-8">{{ $listings->links() }}</div>
            @endif
        </div>
    </section>
@endsection
