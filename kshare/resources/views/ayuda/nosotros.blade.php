@extends('plantillas.ayuda')

@section('titulo', 'Sobre nosotros - K-Share')

@section('contenido_ayuda')
    <h1 class="mb-4 font-bold text-[#8f4659]">Sobre nosotros</h1>
    <p>K-Share es un espacio para coleccionistas de photocards de K-pop. Naci&oacute; para que las cartas repetidas encuentren una nueva colecci&oacute;n y para ayudarte a encontrar las que te faltan.</p>

    <h2 class="mt-7 mb-2 font-bold text-[#8f4659]">Intercambios entre coleccionistas</h2>
    <p>En Tradeos puedes indicar qu&eacute; carta ofreces y cu&aacute;l buscas. En Anuncios puedes consultar las cartas a la venta. Las personas interesadas se ponen de acuerdo por mensaje privado.</p>

    <h2 class="mt-7 mb-2 font-bold text-[#8f4659]">Envi&aacute;is las cartas por vuestra cuenta</h2>
    <p>K-Share facilita el contacto entre cuentas. No cobra pagos ni organiza env&iacute;os.</p>

    <a href="{{ route('trades.index') }}"
        class="mt-6 boton-accion">Ver intercambios</a>
@endsection
