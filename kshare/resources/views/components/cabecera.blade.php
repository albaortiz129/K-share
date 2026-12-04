{{-- Cabecera principal --}}
<header class="w-full border-b border-[#f1e5e8] bg-marco">
    <div
        class="mx-auto flex max-w-[1200px] flex-col items-center gap-4 px-4 py-3 md:flex-row md:justify-between md:px-5">
        {{-- Logo --}}
        <div class="flex w-full justify-center md:flex-1 md:justify-start">
            <a href="{{ url('/') }}" class="block">
                <img src="{{ asset('imagenes/logo.svg') }}" alt="K-Share"
                    class="h-[50px] sm:h-[54px] block object-contain">
            </a>
        </div>

        {{-- Menu principal --}}
        <div class="w-full md:flex-1 flex justify-center">
            <nav aria-label="Men&uacute; principal" class="flex flex-wrap justify-center gap-x-4 gap-y-2 sm:gap-[25px]">
                @foreach (['home' => ['Mercado', 'home'], 'trades.index' => ['Tradeos', 'trades.*'], 'listings.index' => ['Anuncios', 'listings.*']] as $ruta => [$texto, $seccion])
                    <a href="{{ route($ruta) }}" data-texto="{{ $texto }}"
                        @if (request()->routeIs($ruta)) aria-current="page" @endif
                        class="enlace-menu-principal transition-colors {{ request()->routeIs($seccion) ? 'font-bold text-[#8f4659]' : 'font-normal text-[#3f3034] hover:font-bold hover:text-[#8f4659] focus-visible:font-bold focus-visible:text-[#8f4659]' }}">
                        <span>{{ $texto }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Botones de autenticacion --}}
        <div class="w-full md:flex-[1.2] flex items-center justify-center md:justify-end">
            @guest
                <div class="flex items-center gap-1 sm:gap-2">
                    <a href="{{ route('login') }}"
                        class="boton-accion">
                        Iniciar sesión
                    </a>
                    @if (config('kshare.registro_abierto'))
                        <a href="{{ route('register') }}" class="boton-accion">Reg&iacute;strate</a>
                    @endif
                </div>
            @endguest

            @auth
                <div class="flex flex-wrap items-center justify-center gap-2 md:justify-end">
                    <nav aria-label="Mi cuenta" class="flex items-center gap-1">
                        <x-enlace-icono-cabecera href="{{ route('favorites.index') }}" label="Favoritos" imagen="fav.svg"
                            :active="request()->routeIs('favorites.index')" />
                        <x-enlace-icono-cabecera href="{{ route('messages.index') }}" label="Mensajes" imagen="chat.svg"
                            :active="request()->routeIs('messages.*')" :badge="$unreadMessageCount" />
                        <x-enlace-icono-cabecera href="{{ route('profile.index') }}" label="Mi perfil" imagen="perfil.svg"
                            :active="request()->routeIs('profile.index')" />
                    </nav>

                    @if (Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit"
                                class="boton-accion">Cerrar sesi&oacute;n</button>
                        </form>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</header>
