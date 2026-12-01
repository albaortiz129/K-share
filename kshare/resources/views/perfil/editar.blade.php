@extends('plantillas.perfil')

@section('titulo', 'Editar perfil - K-Share')

@section('contenido_perfil')
    <div class="max-w-3xl">
        <h1 class="mb-6 text-3xl font-bold text-[#8f4659]">Editar perfil</h1>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
            class="grid gap-5 rounded-lg border border-[#f1e5e8] bg-white p-4 text-[#3f3034] sm:p-6">
            @csrf
            @method('PATCH')

            @if ($errors->any())
                <ul role="alert" class="list-disc rounded-lg border border-[#f1e5e8] bg-[#faf2f4] py-3 pr-3 pl-8 text-sm text-[#743647]">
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
                        <label class="grid min-w-0 gap-1 text-sm font-bold">
                            Subir foto
                            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" aria-describedby="formatos-perfil"
                                class="w-full min-w-0 rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal file:mr-2 file:font-semibold file:text-[#8f4659]">
                        </label>
                        <p id="formatos-perfil" class="mt-1 text-xs text-[#5c4046]">JPG, PNG o WebP, hasta 2 MB.</p>
                        @if ($user->profile_image)
                            <label class="mt-2 flex items-center gap-2 text-sm">
                                <input type="checkbox" name="quitar_foto" value="1" @checked(old('quitar_foto'))
                                    class="size-4 accent-[#8f4659]">
                                Quitar foto actual
                            </label>
                        @endif
                    </div>
                </div>
            </fieldset>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="grid min-w-0 gap-1 text-sm font-bold">
                    Nombre visible
                    <input name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="100" required
                        class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
                </label>

                <label class="grid min-w-0 gap-1 text-sm font-bold">
                    Nombre de usuario
                    <input name="username" value="{{ old('username', $user->username) }}" autocomplete="username"
                        maxlength="{{ max(30, mb_strlen($user->username)) }}" required
                        class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
                </label>
            </div>

            <label class="grid gap-1 text-sm font-bold">
                Biograf&iacute;a (opcional)
                <textarea name="bio" rows="4" maxlength="255"
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">{{ old('bio', $user->bio) }}</textarea>
            </label>

            <label class="grid gap-1 text-sm font-bold">
                Ciudad o regi&oacute;n (opcional)
                <input name="location" value="{{ old('location', $user->location) }}" maxlength="100"
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit"
                    class="rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#743647]">Guardar cambios</button>
                <a href="{{ route('profile.index') }}" class="text-sm font-semibold text-[#8f4659] underline">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
