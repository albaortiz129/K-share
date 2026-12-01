<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ControladorUsuarios extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Abre los ajustes del usuario que ha iniciado sesion.
     */
    public function edit(Request $request)
    {
        return view('perfil.editar', ['user' => $request->user()]);
    }

    /**
     * Guarda solo los datos editables del perfil.
     */
    public function update(Request $request)
    {
        // La cuenta se obtiene de la sesion, nunca de un ID enviado por el formulario.
        $user = $request->user();
        $usernameTaken = "Ese nombre de usuario ya est\u{00E1} en uso.";
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            // Un nombre antiguo puede conservarse aunque no cumpla el formato actual.
            'username' => [
                'required', 'string',
                Rule::when($request->input('username') !== $user->username, ['alpha_dash:ascii', 'max:30']),
                Rule::unique('users')->ignore($user->id),
            ],
            'bio' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Escribe tu nombre visible.',
            'name.max' => 'El nombre visible no puede superar los 100 caracteres.',
            'username.required' => 'Escribe un nombre de usuario.',
            'username.alpha_dash' => "Usa letras sin tilde, n\u{00FA}meros, guiones o guiones bajos en el nombre de usuario.",
            'username.max' => 'El nombre de usuario no puede superar los 30 caracteres.',
            'username.unique' => $usernameTaken,
            'bio.max' => "La biograf\u{00ED}a no puede superar los 255 caracteres.",
            'location.max' => "La ubicaci\u{00F3}n no puede superar los 100 caracteres.",
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->bio = $validated['bio'] ?? null;
        $user->location = $validated['location'] ?? null;

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            // La restriccion de la tabla cubre cambios simultaneos de nombre.
            throw ValidationException::withMessages(['username' => $usernameTaken]);
        }

        return redirect()->route('profile.index')->with('status', 'Perfil actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
