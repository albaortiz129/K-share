@extends('plantillas.perfil')

@section('titulo', 'Seguridad - K-Share')

@section('contenido_perfil')
    <div class="max-w-2xl">
        <h1 class="mb-5 text-3xl font-bold text-[#8f4659]">Seguridad</h1>
        <h2 class="mb-3 text-lg font-bold">Cambiar contrase&ntilde;a</h2>
        <form action="{{ route('profile.password') }}" method="POST"
            class="grid gap-4 rounded-lg border border-[#f1e5e8] bg-white p-4 sm:p-6">
            @csrf
            @method('PATCH')

            @if ($errors->any())
                <ul role="alert" class="list-disc rounded-lg border border-[#f1e5e8] bg-[#faf2f4] py-3 pr-3 pl-8 text-sm text-[#743647]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <label class="grid gap-1 text-sm font-bold">
                Contrase&ntilde;a actual
                <input type="password" name="current_password" autocomplete="current-password" maxlength="72" required
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>
            <label class="grid gap-1 text-sm font-bold">
                Nueva contrase&ntilde;a
                <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>
            <label class="grid gap-1 text-sm font-bold">
                Confirmar nueva contrase&ntilde;a
                <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>

            <button type="submit"
                class="justify-self-start rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#743647]">
                Cambiar contrase&ntilde;a
            </button>
        </form>
    </div>
@endsection
