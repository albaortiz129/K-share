@extends('plantillas.principal')

@section('titulo', 'Conversacion - K-Share')

@section('contenido')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <a href="{{ route('messages.index') }}" class="text-sm font-semibold text-[#8f4659] underline">Volver a mensajes</a>
        <h1 class="mt-3 mb-5 text-2xl font-bold break-words text-[#8f4659]">{{ '@' . $recipient->username }}</h1>

        @if ($readThrough !== null)
            <form action="{{ route('messages.read', $recipient) }}" method="POST" data-read-messages class="mb-3">
                @csrf
                @method('PATCH')
                <input type="hidden" name="through" value="{{ $readThrough }}">
                <button type="submit" class="text-sm font-semibold text-[#8f4659] underline">
                    Marcar como le&iacute;dos
                </button>
            </form>
        @endif

        <div class="border-y border-[#f1e5e8] py-4">
            @if ($messages->hasPages())
                <nav aria-label="Historial de mensajes" class="mb-4 flex flex-wrap gap-4 text-sm text-[#8f4659]">
                    @if ($messages->nextPageUrl())
                        <a href="{{ $messages->nextPageUrl() }}" class="underline">Mensajes anteriores</a>
                    @endif
                    @if ($messages->previousPageUrl())
                        <a href="{{ $messages->previousPageUrl() }}" class="underline">Mensajes recientes</a>
                    @endif
                </nav>
            @endif

            @if ($messages->isEmpty())
                <p class="text-sm text-[#5c4046]">Todav&iacute;a no hay mensajes.</p>
            @else
                <ol class="grid gap-3">
                    @foreach ($messages->getCollection()->reverse() as $message)
                        @php($mine = (int) $message->sender_id === auth()->id())
                        <li class="w-fit max-w-[85%] rounded-lg border border-[#f1e5e8] px-3 py-2 {{ $mine ? 'justify-self-end bg-[#fce6ed]' : 'bg-white' }}">
                            <div class="mb-1 flex flex-wrap gap-x-3 text-xs text-[#5c4046]">
                                <span class="font-semibold">{{ $mine ? 'Yo' : '@' . $recipient->username }}</span>
                                <time datetime="{{ $message->created_at->toAtomString() }}">{{ $message->created_at->format('d/m/Y H:i') }}</time>
                            </div>
                            <p class="text-sm break-words whitespace-pre-wrap text-[#3f3034]">{{ $message->content }}</p>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        <form action="{{ route('messages.store', $recipient) }}" method="POST" class="mt-4 grid gap-2">
            @csrf
            <label for="message-content" class="text-sm font-semibold text-[#3f3034]">Mensaje</label>
            <textarea id="message-content" name="content" rows="3" maxlength="2000" required
                class="w-full rounded-md border border-[#c99eaa] bg-white px-3 py-2 text-[#3f3034]">{{ old('content') }}</textarea>
            @error('content')
                <p role="alert" class="text-sm text-[#743647]">{{ $message }}</p>
            @enderror
            <button type="submit"
                class="justify-self-end rounded-full bg-[#8f4659] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#743647]">Enviar</button>
        </form>
    </section>
@endsection
