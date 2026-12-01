{{-- El servidor exige una foto al crear. En la edicion se puede conservar la actual. --}}
<fieldset class="grid min-w-0 gap-4 rounded-lg border border-[#f1e5e8] p-4">
    <legend class="px-2 font-bold">Foto de la photocard</legend>
    @if (isset($currentImage))
        <figure class="flex items-center gap-3">
            <img src="{{ $currentImage }}" alt="" class="h-20 w-16 rounded-md bg-[#fff0f4] object-contain">
            <figcaption class="text-sm text-[#5c4046]">Foto actual. Si no a&ntilde;ades otra, se conservar&aacute;.</figcaption>
        </figure>
    @else
        <p class="text-sm text-[#5c4046]">Adjunta un archivo o pega el enlace de una imagen.</p>
    @endif

    <label class="grid min-w-0 gap-1 text-sm font-bold">
        Adjuntar imagen
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" aria-describedby="image-formats"
            class="block w-full min-w-0 rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal text-[#3f3034] file:mr-3 file:font-semibold file:text-[#8f4659]">
    </label>
    <p id="image-formats" class="-mt-2 text-xs text-[#5c4046]">JPG, PNG o WebP, hasta 5 MB.</p>

    <label class="grid min-w-0 gap-1 text-sm font-bold">
        URL de la imagen
        <input type="url" name="image_url" value="{{ old('image_url') }}" maxlength="255"
            placeholder="https://..." class="w-full min-w-0 rounded-lg border border-[#ffb6c8] px-3 py-2 font-normal text-[#3f3034]">
    </label>
</fieldset>
