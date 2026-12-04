<details data-chat-soporte class="group fixed right-4 bottom-4 z-40">
    <summary class="boton-accion h-11 min-w-11 list-none gap-2 shadow-md max-sm:px-0 sm:h-auto [&::-webkit-details-marker]:hidden">
        <img src="{{ asset('imagenes/chat.svg') }}" alt="" width="20" height="20" class="size-5 brightness-0 invert">
        <span class="sr-only group-open:hidden sm:not-sr-only">Ayuda</span>
        <span class="sr-only hidden group-open:inline sm:not-sr-only">Cerrar ayuda</span>
    </summary>
    <section aria-labelledby="titulo-chat-soporte" class="panel-soporte absolute right-0 bottom-full mb-3 flex flex-col overflow-y-auto rounded-lg border border-[#f1e5e8] bg-white shadow-lg">
        <h2 id="titulo-chat-soporte" class="border-b border-[#f1e5e8] bg-marco px-4 py-3 font-bold text-[#8f4659]">Soporte de K-Share</h2>
        @auth
            <p data-soporte-aviso role="status" class="px-4 pt-3 text-[#5c4046]" hidden></p>
            <ol data-soporte-mensajes aria-label="Conversaci&oacute;n con soporte" class="grid min-h-0 gap-2 overflow-y-auto p-4" hidden></ol>
            <form data-soporte-formulario action="{{ route('support.send') }}" method="POST" class="grid gap-2 border-t border-[#f1e5e8] p-4" hidden>
                @csrf
                <label for="mensaje-soporte" class="font-bold">Tu consulta</label>
                <textarea id="mensaje-soporte" name="content" rows="2" maxlength="2000" required
                    class="w-full rounded-md border border-[#c99eaa] px-3 py-2"></textarea>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <a data-soporte-conversacion class="text-[#8f4659] underline">Ver en Mensajes</a>
                    <button type="submit" class="boton-accion disabled:cursor-wait disabled:opacity-60">Enviar</button>
                </div>
            </form>
            <a data-soporte-contacto href="{{ route('contacto') }}" class="px-4 py-3 text-[#8f4659] underline">Otras formas de contacto</a>
        @else
            <div class="grid gap-3 p-4">
                <p>Inicia sesi&oacute;n para enviar una consulta y recibir la respuesta en Mensajes.</p>
                <a href="{{ route('login') }}" class="boton-accion">Iniciar sesi&oacute;n</a>
                <a href="{{ route('contacto') }}" class="text-[#8f4659] underline">Otras formas de contacto</a>
            </div>
        @endauth
    </section>
</details>
