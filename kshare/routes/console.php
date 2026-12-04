<?php

use App\Models\User;
use App\Reglas\LongitudContrasena;
use App\Utilidades\TelegramSoporte;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('cuentas:crear {usuario : Nombre de usuario}', function () {
    // Permite preparar cuentas para una beta sin abrir el registro por web.
    $validacion = Validator::make([
        'username' => $this->argument('usuario'),
        'name' => $this->ask('Nombre visible'),
        'email' => $this->ask('Correo'),
        'password' => $this->secret("Contrase\u{00F1}a"),
        'password_confirmation' => $this->secret("Repite la contrase\u{00F1}a"),
    ], [
        'username' => ['required', 'alpha_dash:ascii', 'max:30', 'unique:users,username'],
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['bail', 'required', 'string', 'min:8', new LongitudContrasena, 'confirmed'],
    ]);

    if ($validacion->fails()) {
        foreach ($validacion->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    if (strcasecmp($validacion->validated()['email'], 'demo@kshare.test') === 0) {
        $this->error('Usa un correo distinto al de demostracion.');

        return 1;
    }

    $usuario = User::create($validacion->validated());
    $this->info('Cuenta creada. ID: ' . $usuario->id);

    return 0;
})->purpose('Crea una cuenta sin abrir el registro publico');

Artisan::command('soporte:telegram {usuario : Tu nombre de usuario en K-Share} {--probar : Envia un aviso de prueba}', function () {
    $nombre = ltrim($this->argument('usuario'), '@');
    $usuario = User::where('username', $nombre)->first();
    if (! $usuario || strcasecmp($usuario->email, 'demo@kshare.test') === 0) {
        $this->error('No se encuentra esa cuenta. Usa un nombre registrado en esta base de K-Share.');

        return 1;
    }

    $this->line('SUPPORT_ADMIN_USER_ID=' . $usuario->id);
    $telegram = app(TelegramSoporte::class);

    if ($this->option('probar')) {
        if ((string) config('services.support.admin_id') !== (string) $usuario->id) {
            $this->error('Configura primero SUPPORT_ADMIN_USER_ID y vuelve a crear el contenedor.');

            return 1;
        }

        if (! $telegram->enviarAviso('Aviso de prueba de K-Share')) {
            $this->error('No se pudo enviar el aviso. Revisa el token, el ID del chat y que hayas iniciado el bot.');

            return 1;
        }

        $this->info('Telegram ha aceptado el aviso de prueba.');

        return 0;
    }

    $chats = $telegram->chatsDeConfiguracion();
    if ($chats === null) {
        $this->error("No se pudo contactar con Telegram. Revisa el token y la conexi\u{00F3}n.");

        return 1;
    }
    if ($chats === []) {
        $this->warn("Abre tu bot, pulsa Iniciar y env\u{00ED}ale kshare por mensaje privado. Luego repite el comando.");

        return 1;
    }
    if (count($chats) > 1) {
        $this->warn('Telegram ha devuelto varios chats. Usa solo el ID de tu propio chat privado.');
    }

    foreach ($chats as $id) {
        $this->line('SUPPORT_TELEGRAM_CHAT_ID=' . $id);
    }

    return 0;
})->purpose('Configura y prueba Telegram para el chat de soporte de K-Share');
