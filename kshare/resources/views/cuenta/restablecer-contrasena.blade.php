@extends('plantillas.principal')

@section('titulo', "Restablecer contrase\u{00F1}a - K-Share")

@section('contenido')
    <section class="mx-auto my-12 w-full max-w-md px-4">
        <h1 class="mb-6 font-bold text-[#8f4659]">Restablecer contrase&ntilde;a</h1>

        <form action="{{ route('password.update') }}" method="POST" class="grid gap-4 rounded-lg border border-[#f1e5e8] p-5 text-[#3f3034]">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            @if ($errors->any())
                <ul role="alert" class="grid gap-1 text-[#743647]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
            <label class="grid gap-1">
                Correo
                <input type="email" name="email" value="{{ $email }}" autocomplete="username" readonly
                    class="w-full rounded-lg border border-[#c99eaa] px-3 py-2">
            </label>
            <label class="grid gap-1">
                Nueva contrase&ntilde;a
                <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required
                    class="w-full rounded-lg border border-[#c99eaa] px-3 py-2">
            </label>
            <label class="grid gap-1">
                Repite la nueva contrase&ntilde;a
                <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required
                    class="w-full rounded-lg border border-[#c99eaa] px-3 py-2">
            </label>
            <button type="submit" class="boton-accion">Guardar nueva contrase&ntilde;a</button>
        </form>

        <a href="{{ route('password.request') }}" class="mt-4 inline-block text-[#8f4659] underline">Solicitar otro enlace</a>
    </section>
@endsection
