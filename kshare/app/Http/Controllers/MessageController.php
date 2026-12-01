<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        // Agrupa solo los mensajes propios y conserva el ultimo por contacto.
        $sent = DB::table('messages')->where('sender_id', $userId)->select('id', 'receiver_id as contact_id');
        $received = DB::table('messages')->where('receiver_id', $userId)->select('id', 'sender_id as contact_id');
        $latestPerContact = DB::query()->fromSub($sent->unionAll($received), 'own_messages')
            ->select('contact_id')->selectRaw('MAX(id) as last_message_id')->groupBy('contact_id');

        $conversations = DB::query()->fromSub($latestPerContact, 'conversations')
            ->join('users', 'users.id', '=', 'conversations.contact_id')
            ->join('messages', 'messages.id', '=', 'conversations.last_message_id')
            ->orderByDesc('messages.id')
            ->simplePaginate(20, ['users.id', 'users.username', 'messages.content', 'messages.sender_id']);

        return view('messages.index', compact('conversations'));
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

        return view('messages.show', compact('recipient', 'messages'));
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
