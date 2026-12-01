<section id="correo" class="mt-8 scroll-mt-4">
    <h2 class="mb-3 font-bold">Cambiar correo de acceso</h2>
    @if (session('estado_correo'))
        <p role="status" class="mb-3 font-bold text-[#8f4659]">{{ session('estado_correo') }}</p>
    @endif
    <form action="{{ route('profile.email') }}" method="POST"
        class="grid gap-4 rounded-lg border border-[#f1e5e8] bg-white p-4 sm:p-6">
        @csrf
        @method('PATCH')

        <p class="break-words text-[#5c4046]">Correo actual: <strong>{{ $user->email }}</strong></p>

        @if ($errors->correo->any())
            <ul role="alert" class="list-disc rounded-lg border border-[#f1e5e8] bg-[#faf2f4] py-3 pr-3 pl-8 text-[#743647]">
                @foreach ($errors->correo->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <label class="grid gap-1 font-bold">
            Nuevo correo
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required
                class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
        </label>
        <label class="grid gap-1 font-bold">
            Confirmar nuevo correo
            <input type="email" name="email_confirmation" value="{{ old('email_confirmation') }}" autocomplete="off"
                maxlength="255" required class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
        </label>
        <label class="grid gap-1 font-bold">
            Contrase&ntilde;a actual
            <input type="password" name="current_password" autocomplete="current-password" maxlength="72" required
                class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
        </label>

        <button type="submit"
            class="boton-accion justify-self-start">
            Cambiar correo
        </button>
    </form>
</section>
