<?php

namespace App\Providers;

use App\Utilidades\MensajesSinLeer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // El enlace usa APP_URL y no el dominio que reciba la peticion.
        ResetPassword::createUrlUsing(fn ($user, $token) => rtrim(config('app.url'), '/') . route('password.reset', [
            'token' => $token,
            'email' => $user->getEmailForPasswordReset(),
        ], false));

        View::composer('components.cabecera', function ($view) {
            $userId = auth()->id();
            $view->with('unreadMessageCount', $userId === null ? 0 : MensajesSinLeer::forUser($userId)->count());
        });
    }
}
