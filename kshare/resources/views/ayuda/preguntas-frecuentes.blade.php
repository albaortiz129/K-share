@extends('plantillas.ayuda')

@section('titulo', 'Preguntas frecuentes - K-Share')

@section('contenido_ayuda')
    <h1 class="mb-5 text-3xl font-bold text-[#8f4659]">Preguntas frecuentes</h1>
    <div class="divide-y divide-[#f1e5e8] border-y border-[#f1e5e8]">
        <details class="py-4">
            <summary class="cursor-pointer font-bold text-[#8f4659]">&iquest;Qu&eacute; diferencia hay entre un anuncio y un tradeo?</summary>
            <p class="mt-2 text-sm leading-relaxed">Un anuncio ofrece una carta a un precio. En un tradeo indicas qu&eacute; carta ofreces y cu&aacute;l buscas a cambio.</p>
        </details>
        <details class="py-4">
            <summary class="cursor-pointer font-bold text-[#8f4659]">&iquest;Necesito una cuenta?</summary>
            <p class="mt-2 text-sm leading-relaxed">Puedes consultar anuncios e intercambios sin registrarte. Para publicar, guardar favoritos o escribir a otra persona, necesitas iniciar sesi&oacute;n.</p>
        </details>
        <details class="py-4">
            <summary class="cursor-pointer font-bold text-[#8f4659]">&iquest;Qui&eacute;n organiza el pago y el env&iacute;o?</summary>
            <p class="mt-2 text-sm leading-relaxed">Las dos personas lo acuerdan por su cuenta. K-Share no procesa pagos ni genera etiquetas de env&iacute;o. Confirma qu&eacute; vais a enviar, en qu&eacute; estado est&aacute; la carta y c&oacute;mo har&eacute;is el seguimiento antes de cerrar el acuerdo.</p>
        </details>
        <details class="py-4">
            <summary class="cursor-pointer font-bold text-[#8f4659]">&iquest;Puedo cambiar o cerrar lo que he publicado?</summary>
            <p class="mt-2 text-sm leading-relaxed">En <a class="font-semibold text-[#8f4659] underline" href="{{ route('listings.mine') }}">Mis anuncios</a> puedes editar un anuncio o marcarlo como vendido. En <a class="font-semibold text-[#8f4659] underline" href="{{ route('trades.mine') }}">Mis intercambios</a> puedes cerrar o reabrir una propuesta.</p>
        </details>
        <details class="py-4">
            <summary class="cursor-pointer font-bold text-[#8f4659]">&iquest;C&oacute;mo protejo mis datos?</summary>
            <p class="mt-2 text-sm leading-relaxed">No publiques tu direcci&oacute;n, tel&eacute;fono ni datos de pago en anuncios, intercambios o en tu biograf&iacute;a. Comparte en privado solo la informaci&oacute;n necesaria para el acuerdo. Nunca compartas contrase&ntilde;as ni c&oacute;digos de acceso.</p>
        </details>
    </div>
@endsection
