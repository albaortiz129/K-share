<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Trade;
use App\Models\User;
use App\Reglas\LongitudContrasena;
use App\Utilidades\FavoritosAnuncios;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ControladorUsuarios extends Controller
{
    /**
     * Muestra los datos y la actividad de la propia cuenta.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $anuncios = Listing::query()->where('user_id', $user->id);
        $actividad = [
            ['total' => (clone $anuncios)->where('is_sold', false)->count(), 'nombre' => 'Anuncios activos', 'ruta' => 'listings.mine'],
            ['total' => (clone $anuncios)->where('is_sold', true)->count(), 'nombre' => 'Anuncios vendidos', 'ruta' => 'listings.mine'],
            ['total' => Trade::query()->where('user_id', $user->id)->where('is_active', true)->count(), 'nombre' => 'Intercambios abiertos', 'ruta' => 'trades.mine'],
            ['total' => FavoritosAnuncios::forUser($user->id)->distinct()->count('photocard_id'), 'nombre' => 'Favoritos', 'ruta' => 'favorites.index'],
        ];

        return view('perfil.principal', compact('user', 'actividad'));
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
            'foto' => ['bail', 'nullable', 'prohibits:quitar_foto', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quitar_foto' => ['sometimes', 'boolean'],
        ], [
            'name.required' => 'Escribe tu nombre visible.',
            'name.max' => 'El nombre visible no puede superar los 100 caracteres.',
            'username.required' => 'Escribe un nombre de usuario.',
            'username.alpha_dash' => "Usa letras sin tilde, n\u{00FA}meros, guiones o guiones bajos en el nombre de usuario.",
            'username.max' => 'El nombre de usuario no puede superar los 30 caracteres.',
            'username.unique' => $usernameTaken,
            'bio.max' => "La biograf\u{00ED}a no puede superar los 255 caracteres.",
            'location.max' => "La ubicaci\u{00F3}n no puede superar los 100 caracteres.",
            'foto.prohibits' => 'Elige entre subir una foto nueva o quitar la actual.',
            'foto.image' => 'Selecciona una imagen JPG, PNG o WebP.',
            'foto.mimes' => 'Selecciona una imagen JPG, PNG o WebP.',
            'foto.max' => 'La foto no puede superar los 2 MB.',
            'foto.uploaded' => 'No se pudo subir la foto. Vuelve a intentarlo.',
        ]);

        $anterior = $user->profile_image;
        $foto = $request->file('foto')?->store('perfiles', 'public');
        if ($foto === false) {
            throw ValidationException::withMessages(['foto' => 'No se pudo guardar la foto. Vuelve a intentarlo.']);
        }

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->bio = $validated['bio'] ?? null;
        $user->location = $validated['location'] ?? null;
        $user->profile_image = $foto ?? ($request->boolean('quitar_foto') ? null : $anterior);

        try {
            $user->save();
        } catch (Throwable $exception) {
            if ($foto !== null) {
                Storage::disk('public')->delete($foto);
            }

            if ($exception instanceof UniqueConstraintViolationException) {
                // La restriccion de la tabla cubre cambios simultaneos de nombre.
                throw ValidationException::withMessages(['username' => $usernameTaken]);
            }

            throw $exception;
        }

        // Solo borramos fotos antiguas generadas en la carpeta de perfiles.
        if ($anterior !== null && $anterior !== $user->profile_image
            && preg_match('/\Aperfiles\/[a-zA-Z0-9]{40}\.(?:jpe?g|png|webp)\z/', $anterior)) {
            Storage::disk('public')->delete($anterior);
        }

        return redirect()->route('profile.index')->with('status', 'Perfil actualizado.');
    }

    public function actualizarCorreo(Request $request)
    {
        $user = $request->user();
        $ocupado = "Ese correo ya est\u{00E1} asociado a otra cuenta.";
        $validated = $request->validateWithBag('correo', [
            'email' => ['bail', 'required', 'email', 'max:255', 'confirmed', Rule::unique('users')->ignore($user->id)],
            'current_password' => ['bail', 'required', 'string', 'max:72', 'current_password'],
        ], [
            'email.required' => 'Escribe el correo nuevo.',
            'email.email' => "Escribe un correo v\u{00E1}lido.",
            'email.max' => 'El correo no puede superar los 255 caracteres.',
            'email.confirmed' => "La confirmaci\u{00F3}n no coincide con el correo nuevo.",
            'email.unique' => $ocupado,
            'current_password.required' => "Escribe tu contrase\u{00F1}a actual.",
            'current_password.current_password' => "La contrase\u{00F1}a actual no es correcta.",
        ]);

        if (strcasecmp($user->email, $validated['email']) === 0) {
            return redirect()->to(route('profile.edit') . '#correo')->with('estado_correo', 'El correo no ha cambiado.');
        }

        // La verificacion de la direccion anterior no se traslada a la nueva.
        $user->email = $validated['email'];
        $user->email_verified_at = null;
        $user->setRememberToken(Str::random(60));

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => $ocupado])->errorBag('correo');
        }

        $request->session()->regenerate(true);

        return redirect()->to(route('profile.edit') . '#correo')->with('estado_correo', 'Correo de acceso actualizado.');
    }

    public function actualizarContrasena(Request $request)
    {
        $validated = $request->validateWithBag('contrasena', [
            'current_password' => ['bail', 'required', 'string', 'max:72', 'current_password'],
            'password' => ['bail', 'required', 'string', 'min:8', new LongitudContrasena, 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => "Escribe tu contrase\u{00F1}a actual.",
            'current_password.current_password' => "La contrase\u{00F1}a actual no es correcta.",
            'password.required' => "Escribe una contrase\u{00F1}a nueva.",
            'password.min' => "La contrase\u{00F1}a nueva debe tener al menos 8 caracteres.",
            'password.confirmed' => "La confirmaci\u{00F3}n no coincide con la contrase\u{00F1}a nueva.",
            'password.different' => "La contrase\u{00F1}a nueva debe ser distinta de la actual.",
        ]);

        $user = $request->user();
        // User cifra la clave; el token nuevo invalida los accesos recordados.
        $user->password = $validated['password'];
        $user->setRememberToken(Str::random(60));
        $user->save();
        $request->session()->regenerate(true);

        return redirect()->to(route('profile.edit') . '#contrasena')->with('estado_contrasena', "Contrase\u{00F1}a actualizada.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
