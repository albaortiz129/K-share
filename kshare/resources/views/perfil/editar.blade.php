@extends('plantillas.principal')

@section('titulo', 'Editar perfil - K-Share')

@section('contenido')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <h1 class="mb-6 text-3xl font-bold text-[#8f4659]">Editar perfil</h1>

        <form action="{{ route('profile.update') }}" method="POST"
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

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="grid min-w-0 gap-1 text-sm font-bold">
                    Nombre visible
                    <input name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="100" required
                        class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
                </label>

                <label class="grid min-w-0 gap-1 text-sm font-bold">
                    Nombre de usuario
                    <input name="username" value="{{ old('username', $user->username) }}" autocomplete="username" maxlength="30" required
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
    </section>
@endsection
