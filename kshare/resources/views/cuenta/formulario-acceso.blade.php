@extends('plantillas.principal')

@section('titulo', $registering ? 'Registro - K-Share' : 'Iniciar sesion - K-Share')

@section('contenido')
    <section class="mx-auto my-12 w-full max-w-md px-4">
        <h1 class="mb-6 text-3xl font-bold text-[#8f4659]">
            @if ($registering)
                Crear cuenta
            @else
                Iniciar sesi&oacute;n
            @endif
        </h1>

        <form method="POST" action="{{ route($registering ? 'register.store' : 'login.store') }}"
            class="grid gap-4 rounded-lg border border-[#f1e5e8] bg-white p-5 text-[#3f3034]">
            @csrf

            @if ($errors->any())
                <ul role="alert" class="grid gap-1 text-sm text-[#8f4659]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @if ($registering)
                <label class="grid gap-1">
                    Nombre de usuario
                    <input name="username" value="{{ old('username') }}" autocomplete="username" maxlength="30"
                        required class="rounded-lg border border-[#c99eaa] px-3 py-2">
                </label>
                <label class="grid gap-1">
                    Nombre
                    <input name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100"
                        required class="rounded-lg border border-[#c99eaa] px-3 py-2">
                </label>
            @endif

            <label class="grid gap-1">
                Correo
                <input type="email" name="email" value="{{ old('email') }}" maxlength="255"
                    autocomplete="{{ $registering ? 'email' : 'username' }}" required
                    class="rounded-lg border border-[#c99eaa] px-3 py-2">
            </label>
            <label class="grid gap-1">
                Contrase&ntilde;a
                <input type="password" name="password" maxlength="72"
                    autocomplete="{{ $registering ? 'new-password' : 'current-password' }}"
                    @if ($registering) minlength="8" @endif required
                    class="rounded-lg border border-[#c99eaa] px-3 py-2">
            </label>
            @if ($registering)
                <label class="grid gap-1">
                    Repite la contrase&ntilde;a
                    <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8"
                        maxlength="72" required class="rounded-lg border border-[#c99eaa] px-3 py-2">
                </label>
            @endif

            <button type="submit" class="rounded-full bg-[#8f4659] px-4 py-2 font-semibold text-white hover:bg-[#743647]">
                {{ $registering ? 'Crear cuenta' : 'Entrar' }}
            </button>
        </form>

        <a href="{{ route($registering ? 'login' : 'register') }}" class="mt-4 inline-block text-[#8f4659] underline">
            @if ($registering)
                Ya tengo cuenta
            @else
                Crear una cuenta
            @endif
        </a>
    </section>
@endsection
