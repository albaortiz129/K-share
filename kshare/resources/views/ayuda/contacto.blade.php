@extends('plantillas.ayuda')

@section('titulo', 'Contacto - K-Share')

@section('contenido_ayuda')
    @php($supportEmail = filter_var(config('services.support.address'), FILTER_VALIDATE_EMAIL))

    <h1 class="mb-5 text-3xl font-bold text-[#8f4659]">Contacto</h1>

    <h2 class="mb-2 text-lg font-bold text-[#8f4659]">Hablar con otro coleccionista</h2>
    <p class="mb-3 leading-relaxed">Para preguntar por una carta o acordar el env&iacute;o, pulsa <strong>Contactar</strong> en su anuncio o intercambio.</p>
    <a href="{{ route('messages.index') }}" class="text-sm font-bold text-[#8f4659] underline">Ir a mensajes</a>

    <h2 class="mt-7 mb-2 text-lg font-bold text-[#8f4659]">Ayuda con K-Share</h2>
    @if ($supportEmail)
        <p class="leading-relaxed">Para consultas sobre tu cuenta o para comunicar un problema, escr&iacute;benos a
            <a href="mailto:{{ $supportEmail }}" class="font-bold break-words text-[#8f4659] underline">{{ $supportEmail }}</a>.
            No env&iacute;es contrase&ntilde;as ni datos de pago.
        </p>
    @else
        <p class="leading-relaxed">El correo de soporte a&uacute;n no est&aacute; disponible. Puedes consultar las <a href="{{ route('faq') }}"
            class="font-bold text-[#8f4659] underline">preguntas frecuentes</a>.</p>
    @endif
@endsection
