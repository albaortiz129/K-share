<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Utilidades\TelegramSoporte;
use Illuminate\Http\Request;

class ControladorSoporte extends Controller
{
    public function historial(Request $request)
    {
        $usuario = $request->user();
        $admin = $this->administrador($usuario);

        // El historial solo incluye mensajes entre la cuenta actual y soporte.
        $mensajes = Message::query()
            ->where(fn ($consulta) => $consulta->where('sender_id', $usuario->id)->where('receiver_id', $admin->id))
            ->orWhere(fn ($consulta) => $consulta->where('sender_id', $admin->id)->where('receiver_id', $usuario->id))
            ->latest('id')->limit(30)->get()
            ->reverse()->values()
            ->map(fn (Message $mensaje) => $this->datosMensaje($mensaje, $usuario));

        return response()->json([
            'mensajes' => $mensajes,
            'conversacion' => route('messages.show', $admin),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function enviar(Request $request, TelegramSoporte $telegram)
    {
        $usuario = $request->user();
        $admin = $this->administrador($usuario);
        $datos = $request->validate(['content' => ['required', 'string', 'max:2000']]);

        $mensaje = new Message;
        $mensaje->sender_id = $usuario->id;
        $mensaje->receiver_id = $admin->id;
        $mensaje->content = $datos['content'];
        $mensaje->save();

        // El mensaje queda en la bandeja aunque falle el aviso.
        $telegram->enviarAviso('Nueva consulta en K-Share');

        return response()->json($this->datosMensaje($mensaje, $usuario), 201);
    }

    private function administrador(User $usuario): User
    {
        $id = filter_var(config('services.support.admin_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $admin = $id ? User::find($id) : null;

        abort_if(! $admin || strcasecmp($admin->email, 'demo@kshare.test') === 0, 503, "El chat de soporte no est\u{00E1} disponible.");
        abort_if($admin->is($usuario), 403, 'Puedes responder a las consultas desde Mensajes.');

        return $admin;
    }

    private function datosMensaje(Message $mensaje, User $usuario): array
    {
        return [
            'id' => $mensaje->id,
            'texto' => $mensaje->content,
            'propio' => (int) $mensaje->sender_id === $usuario->id,
        ];
    }
}
