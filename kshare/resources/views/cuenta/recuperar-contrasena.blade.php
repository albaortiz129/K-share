@extends('plantillas.principal')

@section('titulo', "Recuperar contrase\u{00F1}a - K-Share")

@section('contenido')
    <section class="mx-auto my-12 w-full max-w-md px-4">
        <h1 class="mb-2 font-bold text-[#8f4659]">Recuperar contrase&ntilde;a</h1>
        <p class="mb-6 text-[#5c4046]">Introduce el correo con el que te registraste para solicitar un enlace de recuperaci&oacute;n.</p>

        @if (session('status'))
            <p role="status" class="mb-4 font-bold text-[#8f4659]">{{ session('status') }}</p>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="grid gap-4 rounded-lg border border-[#f1e5e8] p-5 text-[#3f3034]">
            @csrf
            <label class="grid gap-1">
                Correo
                <input type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email"
                    required class="w-full rounded-lg border border-[#c99eaa] px-3 py-2">
            </label>
            @error('email')
                <p role="alert" class="text-[#743647]">{{ $message }}</p>
            @enderror
            <button type="submit" class="boton-accion">Solicitar enlace</button>
        </form>

        <a href="{{ route('login') }}" class="mt-4 inline-block text-[#8f4659] underline">Volver a iniciar sesi&oacute;n</a>
    </section>
@endsection
