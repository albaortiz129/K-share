@extends('plantillas.principal')

@section('titulo', 'Mensajes - K-Share')

@section('contenido')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <h1 class="mb-6 text-3xl font-bold text-[#8f4659]">Mensajes</h1>

        @if ($conversations->isEmpty())
            <p class="border-y border-[#f1e5e8] py-6 text-sm text-[#5c4046]">Todav&iacute;a no tienes conversaciones.</p>
        @else
            <ul class="divide-y divide-[#f1e5e8] border-y border-[#f1e5e8]">
                @foreach ($conversations as $conversation)
                    <li>
                        <a href="{{ route('messages.show', $conversation->id) }}"
                            class="block px-3 py-4 hover:bg-[#faf2f4] focus-visible:bg-[#faf2f4]">
                            <span class="flex items-start gap-2">
                                <span class="min-w-0 text-sm font-bold break-words text-[#8f4659]">{{ '@' . $conversation->username }}</span>
                                @if ($conversation->unread_count)
                                    <span class="shrink-0 rounded-full bg-[#fce6ed] px-2 py-0.5 text-xs font-bold text-[#743647]">
                                        {{ $conversation->unread_count }} sin leer
                                    </span>
                                @endif
                            </span>
                            <span class="mt-1 block truncate text-sm text-[#5c4046]">
                                @if ((int) $conversation->sender_id === auth()->id())
                                    T&uacute;:
                                @endif
                                {{ $conversation->content }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            @if ($conversations->hasPages())
                <div class="mt-5">{{ $conversations->links() }}</div>
            @endif
        @endif
    </section>
@endsection
