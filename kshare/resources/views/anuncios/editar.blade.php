@extends('plantillas.principal')

@section('titulo', 'Editar anuncio - K-Share')

@section('contenido')
    @php
        $card = $listing->photocard;
        $source = $card?->image_url;
        $currentImage = $source && \Illuminate\Support\Str::startsWith($source, ['http://', 'https://', '/'])
            ? $source
            : asset($source ?: 'imagenes/logo.svg');
    @endphp

    <section class="mx-auto max-w-2xl px-4 py-10 sm:px-6">
        <a href="{{ route('listings.mine') }}" class="text-sm font-semibold text-[#8f4659] underline">Volver a mis anuncios</a>
        <h1 class="mt-3 text-3xl font-bold text-[#8f4659]">Editar anuncio</h1>
        <p class="mt-1 mb-6 text-sm break-words text-[#5c4046]">{{ $card?->idol_name }} &middot; {{ $card?->group_name }}</p>

        <form action="{{ route('listings.update', $listing) }}" method="POST" enctype="multipart/form-data"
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

            <label class="grid gap-1 text-sm font-bold">
                Precio ({{ $listing->currency }})
                <input type="number" name="price" value="{{ old('price', $listing->price) }}" min="0" max="999999.99"
                    step="0.01" required class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">
            </label>

            <label class="grid gap-1 text-sm font-bold">
                Descripci&oacute;n
                <textarea name="description" rows="4"
                    class="w-full rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal">{{ old('description', $listing->description) }}</textarea>
            </label>

            @include('anuncios.parciales.campos-imagen', ['currentImage' => $currentImage])

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit"
                    class="rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#743647]">Guardar cambios</button>
                <a href="{{ route('listings.mine') }}" class="text-sm font-semibold text-[#8f4659] underline">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
