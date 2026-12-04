{{-- Cabecera principal --}}
<header class="w-full border-b border-[#f1e5e8] bg-marco">
    <div class="cabecera-interior mx-auto max-w-[1200px] px-4 md:px-5">
        {{-- Logo --}}
        <div class="cabecera-logo flex min-w-0 justify-start">
            <a href="{{ url('/') }}" class="block">
                <img src="{{ asset('imagenes/logo.svg') }}" alt="K-Share"
                    class="block h-10 max-w-full object-contain sm:h-12">
            </a>
        </div>

        {{-- Menu principal --}}
        <div class="cabecera-menu flex justify-center">
            <nav aria-label="Men&uacute; principal" class="flex flex-wrap justify-center gap-x-5 gap-y-1 sm:gap-x-6">
                @foreach (['home' => ['Mercado', 'home'], 'trades.index' => ['Tradeos', 'trades.*'], 'listings.index' => ['Anuncios', 'listings.*']] as $ruta => [$texto, $seccion])
                    <a href="{{ route($ruta) }}" data-texto="{{ $texto }}"
                        @if (request()->routeIs($ruta)) aria-current="page" @endif
                        @if (request()->routeIs($seccion)) data-seccion-activa @endif
                        class="enlace-menu-principal">
                        <span>{{ $texto }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Botones de autenticacion --}}
        <div class="cabecera-cuenta flex items-center justify-end">
            @guest
                <div class="flex items-center gap-1 sm:gap-2">
                    <a href="{{ route('login') }}"
                        class="boton-accion boton-cabecera boton-secundario">
                        Iniciar sesi&oacute;n
                    </a>
                    @if (config('kshare.registro_abierto'))
                        <a href="{{ route('register') }}" class="boton-accion boton-cabecera">Reg&iacute;strate</a>
                    @endif
                </div>
            @endguest

            @auth
                <div class="flex items-center justify-end gap-1 sm:gap-2">
                    <nav aria-label="Mi cuenta" class="flex items-center gap-1">
                        <x-enlace-icono-cabecera href="{{ route('favorites.index') }}" label="Favoritos" imagen="fav.svg"
                            :active="request()->routeIs('favorites.index')" />
                        <x-enlace-icono-cabecera href="{{ route('messages.index') }}" label="Mensajes" imagen="chat.svg"
                            :active="request()->routeIs('messages.*')" :badge="$unreadMessageCount" />
                        <x-enlace-icono-cabecera href="{{ route('profile.index') }}" label="Mi perfil" imagen="perfil.svg"
                            :active="request()->routeIs('profile.*')" />
                    </nav>

                    @if (Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="boton-accion boton-cuadrado" title="Cerrar sesi&oacute;n">
                                <span class="icono interfaz-salir" aria-hidden="true"></span>
                                <span class="sr-only">Cerrar sesi&oacute;n</span>
                            </button>
                        </form>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</header>
