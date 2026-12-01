<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Utilidades\MensajesSinLeer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControladorMensajes extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        // Agrupa solo los mensajes propios y conserva el ultimo por contacto.
        $sent = DB::table('messages')->where('sender_id', $userId)->select('id', 'receiver_id as contact_id');
        $received = DB::table('messages')->where('receiver_id', $userId)->select('id', 'sender_id as contact_id');
        $latestPerContact = DB::query()->fromSub($sent->unionAll($received), 'own_messages')
            ->select('contact_id')->selectRaw('MAX(id) as last_message_id')->groupBy('contact_id');
        $unreadPerContact = MensajesSinLeer::forUser($userId)
            ->select('sender_id')->selectRaw('COUNT(*) as unread_count')->groupBy('sender_id');

        $conversations = DB::query()->fromSub($latestPerContact, 'conversations')
            ->join('users', 'users.id', '=', 'conversations.contact_id')
            ->join('messages', 'messages.id', '=', 'conversations.last_message_id')
            ->leftJoinSub($unreadPerContact, 'unread', 'unread.sender_id', '=', 'conversations.contact_id')
            ->orderByDesc('messages.id')
            ->simplePaginate(20, ['users.id', 'users.username', 'messages.content', 'messages.sender_id', 'unread.unread_count']);

        return view('mensajes.bandeja', compact('conversations'));
    }

    public function show(Request $request, User $recipient)
    {
        $user = $request->user();
        $this->ensureValidContact($user, $recipient);

        // Nunca se consulta un hilo que no incluya a la cuenta autenticada.
        $messages = Message::query()
            ->where(fn ($query) => $query->where('sender_id', $user->id)->where('receiver_id', $recipient->id))
            ->orWhere(fn ($query) => $query->where('sender_id', $recipient->id)->where('receiver_id', $user->id))
            ->latest('id')
            ->simplePaginate(20);

        // Al abrir el historial no se marcan como leidos los mensajes mas recientes.
        $readThrough = $messages->currentPage() === 1 ? $messages->first()?->id : null;
        if ($readThrough !== null && ! MensajesSinLeer::forUser($user->id)
            ->where('sender_id', $recipient->id)->where('id', '<=', $readThrough)->exists()) {
            $readThrough = null;
        }

        return view('mensajes.conversacion', compact('recipient', 'messages', 'readThrough'));
    }

    public function markRead(Request $request, User $recipient)
    {
        $user = $request->user();
        $this->ensureValidContact($user, $recipient);
        $validated = $request->validate(['through' => ['required', 'integer', 'min:1']]);

        // El limite conserva como no leidos los mensajes que llegaron despues de abrir el hilo.
        MensajesSinLeer::forUser($user->id)->where('sender_id', $recipient->id)
            ->where('id', '<=', $validated['through'])->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json(['unreadCount' => MensajesSinLeer::forUser($user->id)->count()]);
        }

        return redirect()->route('messages.show', $recipient);
    }

    public function store(Request $request, User $recipient)
    {
        $user = $request->user();
        $this->ensureValidContact($user, $recipient);
        $validated = $request->validate(['content' => ['required', 'string', 'max:2000']]);

        $message = new Message;
        $message->sender_id = $user->id;
        $message->receiver_id = $recipient->id;
        $message->content = $validated['content'];
        $message->save();

        return redirect()->route('messages.show', $recipient);
    }

    private function ensureValidContact(User $user, User $recipient): void
    {
        abort_if($user->is($recipient) || strcasecmp($recipient->email, 'demo@kshare.test') === 0, 404);
    }
}
