@extends('plantillas.perfil')

@section('titulo', 'Editar perfil - K-Share')

@section('contenido_perfil')
    <div class="max-w-3xl">
        <h1 class="mb-6 font-bold text-[#8f4659]">Editar perfil</h1>
        <nav aria-label="Ajustes del perfil" class="mb-6 flex flex-wrap gap-x-4 gap-y-2 text-[#8f4659]">
            <a href="#datos-perfil" class="font-bold underline">Datos y foto</a>
            <a href="#correo" class="font-bold underline">Correo de acceso</a>
            <a href="#contrasena" class="font-bold underline">Contrase&ntilde;a</a>
        </nav>

        @if ($errors->correo->any() || $errors->contrasena->any())
            <p role="alert" class="mb-4 text-[#743647]">
                @if ($errors->correo->any())
                    <a href="#correo" class="font-bold underline">Revisa el cambio de correo.</a>
                @endif
                @if ($errors->contrasena->any())
                    <a href="#contrasena" class="font-bold underline">Revisa el cambio de contrase&ntilde;a.</a>
                @endif
            </p>
        @endif

        <form id="datos-perfil" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
            class="grid gap-5 rounded-lg border border-[#f1e5e8] bg-white p-4 text-[#3f3034] sm:p-6">
            @csrf
            @method('PATCH')

            @if ($errors->any())
                <ul role="alert" class="list-disc rounded-lg border border-[#f1e5e8] bg-[#faf2f4] py-3 pr-3 pl-8 text-[#743647]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <fieldset class="border-b border-[#f1e5e8] pb-5">
                <legend class="mb-3 font-bold text-[#8f4659]">Foto de perfil</legend>
                <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center">
                    <x-avatar-perfil :user="$user" />
                    <div class="min-w-0">
                        <label class="grid min-w-0 gap-1 font-bold">
                            Subir foto
                            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" aria-describedby="formatos-perfil"
                                class="w-full min-w-0 rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal file:mr-2 file:font-bold file:text-[#8f4659]">
                        </label>
                        <p id="formatos-perfil" class="mt-1 text-[#5c4046]">JPG, PNG o WebP, hasta 2 MB.</p>
                        @if ($user->profile_image)
                            <label class="mt-2 flex items-center gap-2">
                                <input type="checkbox" name="quitar_foto" value="1" @checked(old('quitar_foto'))
                                    class="size-4 accent-[#8f4659]">
                                Quitar foto actual
                            </label>
                        @endif
                    </div>
                </div>
            </fieldset>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="grid min-w-0 gap-1 font-bold">
                    Nombre visible
                    <input name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="100" required
                        class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
                </label>

                <label class="grid min-w-0 gap-1 font-bold">
                    Nombre de usuario
                    <input name="username" value="{{ old('username', $user->username) }}" autocomplete="username"
                        maxlength="{{ max(30, mb_strlen($user->username)) }}" required
                        class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
                </label>
            </div>

            <label class="grid gap-1 font-bold">
                Biograf&iacute;a (opcional)
                <textarea name="bio" rows="4" maxlength="255"
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">{{ old('bio', $user->bio) }}</textarea>
            </label>

            <label class="grid gap-1 font-bold">
                Ciudad o regi&oacute;n (opcional)
                <input name="location" value="{{ old('location', $user->location) }}" maxlength="100"
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit"
                    class="boton-accion">Guardar cambios</button>
                <a href="{{ route('profile.index') }}" class="boton-accion">Cancelar</a>
            </div>
        </form>

        @include('perfil.parciales.correo')
        @include('perfil.parciales.contrasena')
    </div>
@endsection
