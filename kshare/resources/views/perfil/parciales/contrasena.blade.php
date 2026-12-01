    <section id="contrasena" class="mt-8 scroll-mt-4">
        <h2 class="mb-3 font-bold">Cambiar contrase&ntilde;a</h2>
        @if (session('estado_contrasena'))
            <p role="status" class="mb-3 font-bold text-[#8f4659]">{{ session('estado_contrasena') }}</p>
        @endif
        <form action="{{ route('profile.password') }}" method="POST"
            class="grid gap-4 rounded-lg border border-[#f1e5e8] bg-white p-4 sm:p-6">
            @csrf
            @method('PATCH')

            @if ($errors->contrasena->any())
                <ul role="alert" class="list-disc rounded-lg border border-[#f1e5e8] bg-[#faf2f4] py-3 pr-3 pl-8 text-[#743647]">
                    @foreach ($errors->contrasena->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <label class="grid gap-1 font-bold">
                Contrase&ntilde;a actual
                <input type="password" name="current_password" autocomplete="current-password" maxlength="72" required
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>
            <label class="grid gap-1 font-bold">
                Nueva contrase&ntilde;a
                <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>
            <label class="grid gap-1 font-bold">
                Confirmar nueva contrase&ntilde;a
                <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>

            <button type="submit"
                class="boton-accion justify-self-start">
                Cambiar contrase&ntilde;a
            </button>
        </form>
    </section>
