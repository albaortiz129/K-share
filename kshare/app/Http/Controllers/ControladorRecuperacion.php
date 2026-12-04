<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Reglas\LongitudContrasena;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ControladorRecuperacion extends Controller
{
    public function solicitar(Request $request)
    {
        $datos = $request->validate(['email' => ['required', 'email', 'max:255']]);

        if (config('mail.default') === 'log') {
            return back()->with('status', "La recuperaci\u{00F3}n por correo a\u{00FA}n no est\u{00E1} disponible.");
        }

        try {
            if (strcasecmp($datos['email'], 'demo@kshare.test') !== 0) {
                Password::sendResetLink($datos);
            }
        } catch (TransportExceptionInterface) {
            Log::warning('No se pudo enviar un correo de recuperacion de K-Share.');
        }

        // Ni el resultado del broker ni un fallo del proveedor revelan si existe la cuenta.
        return back()->with('status', "Si hay una cuenta con ese correo, recibir\u{00E1}s un enlace para restablecer la contrase\u{00F1}a.");
    }

    public function formulario(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        if (! $this->formatoValido($token) || ! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->route('password.request')->withErrors(['email' => __('passwords.token')]);
        }

        return response()->view('cuenta.restablecer-contrasena', compact('token', 'email'))
            ->header('Referrer-Policy', 'no-referrer')
            ->header('Cache-Control', 'no-store');
    }

    public function restablecer(Request $request)
    {
        $datos = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'token' => ['required', 'string', 'regex:/\A[a-f0-9]{64}\z/'],
            'password' => ['bail', 'required', 'string', 'min:8', new LongitudContrasena, 'confirmed'],
        ], [
            'token.required' => __('passwords.token'),
            'token.regex' => __('passwords.token'),
        ]);

        $resultado = strcasecmp($datos['email'], 'demo@kshare.test') === 0
            ? Password::INVALID_TOKEN
            : Password::reset($datos, function (User $usuario, string $contrasena) {
                $usuario->getConnection()->transaction(function () use ($usuario, $contrasena) {
                    $usuario->password = $contrasena;
                    $usuario->setRememberToken(Str::random(60));
                    $usuario->save();

                    // En el entorno habitual, cierra las sesiones anteriores de la cuenta.
                    if (config('session.driver') === 'database') {
                        DB::connection(config('session.connection'))->table(config('session.table'))
                            ->where('user_id', $usuario->id)->delete();
                    }
                });

                event(new PasswordReset($usuario));
            });

        if ($resultado !== Password::PASSWORD_RESET) {
            return redirect()->route('password.request')->withErrors(['email' => __('passwords.token')]);
        }

        $request->session()->regenerate(true);

        return redirect()->route('login')->with('status', __('passwords.reset'));
    }

    private function formatoValido(mixed $token): bool
    {
        return is_string($token) && preg_match('/\A[a-f0-9]{64}\z/', $token) === 1;
    }
}
