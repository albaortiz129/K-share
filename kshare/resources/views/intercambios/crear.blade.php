@extends('plantillas.principal')

@section('titulo', 'Publicar intercambio - K-Share')

@section('contenido')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <a href="{{ route('trades.index') }}" class="text-sm font-semibold text-[#8f4659] underline">Volver a Tradeos</a>
        <h1 class="mt-3 mb-6 text-3xl font-bold text-[#8f4659]">Publicar intercambio</h1>

        <form action="{{ route('trades.store') }}" method="POST" class="grid gap-5 text-[#3f3034]">
            @csrf

            @if ($errors->any())
                <ul role="alert" class="list-disc rounded-lg border border-[#f1e5e8] bg-[#faf2f4] py-3 pr-3 pl-8 text-sm text-[#743647]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                @foreach (['have' => 'Carta que ofrezco', 'want' => 'Carta que busco'] as $side => $title)
                    <fieldset class="grid min-w-0 gap-3 rounded-lg border border-[#f1e5e8] bg-white p-4">
                        <legend class="px-2 font-bold {{ $side === 'have' ? 'text-[#8f4659]' : 'text-[#28647a]' }}">{{ $title }}</legend>
                        @foreach (['group_name' => 'Grupo', 'idol_name' => 'Idol', 'album_era' => 'Album o era', 'rarity' => 'Version o rareza'] as $field => $label)
                            <label class="grid gap-1 text-sm font-medium">
                                {{ $label }}
                                <input name="{{ $side }}[{{ $field }}]" value="{{ old($side . '.' . $field) }}"
                                    maxlength="100" required class="w-full rounded-md border border-[#c99eaa] px-3 py-2">
                            </label>
                        @endforeach
                        <label class="grid gap-1 text-sm font-medium">
                            Enlace de la foto{{ $side === 'want' ? ' (opcional)' : '' }}
                            <input type="url" name="{{ $side }}[image_url]" value="{{ old($side . '.image_url') }}"
                                maxlength="255" @required($side === 'have')
                                class="w-full rounded-md border border-[#c99eaa] px-3 py-2">
                        </label>
                    </fieldset>
                @endforeach
            </div>

            <label class="grid gap-1 text-sm font-medium">
                Descripci&oacute;n (opcional)
                <textarea name="description" rows="3" maxlength="1500"
                    class="w-full rounded-md border border-[#c99eaa] bg-white px-3 py-2">{{ old('description') }}</textarea>
            </label>

            <button type="submit"
                class="justify-self-start rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#743647]">
                Publicar intercambio
            </button>
        </form>
    </section>
@endsection
