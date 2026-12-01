<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Reglas\LongitudContrasena;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ControladorAutenticacion extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'alpha_dash:ascii', 'max:30', 'unique:users,username'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:8', new LongitudContrasena, 'confirmed'],
        ]);

        $this->rejectDemoAccount($validated['email']);

        // El modelo User se encarga de cifrar la clave.
        Auth::login(User::create($validated));
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        $this->rejectDemoAccount($credentials['email']);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'El correo o la clave no son correctos.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function rejectDemoAccount(string $email): void
    {
        // Conserva los anuncios de prueba sin habilitar su antigua cuenta.
        if (strcasecmp($email, 'demo@kshare.test') === 0) {
            throw ValidationException::withMessages([
                'email' => 'Este correo no se puede utilizar.',
            ]);
        }
    }
}
