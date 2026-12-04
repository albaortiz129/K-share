<?php

use App\Http\Controllers\ControladorAutenticacion;
use App\Http\Controllers\ControladorInicio;
use App\Http\Controllers\ControladorAnuncios;
use App\Http\Controllers\ControladorMensajes;
use App\Http\Controllers\ControladorIntercambios;
use App\Http\Controllers\ControladorUsuarios;
use App\Http\Controllers\ControladorFavoritos;
use App\Http\Controllers\ControladorSoporte;
use App\Http\Controllers\ControladorRecuperacion;
use App\Http\Middleware\RegistroAbierto;
use Illuminate\Support\Facades\Route;

// Pagina principal de la web.
// Usa ControladorInicio porque el inicio no solo muestra HTML:
// tambien necesita recibir los ultimos anuncios publicados.
Route::get('/', [ControladorInicio::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'cuenta.formulario-acceso', ['registering' => false])->name('login');
    Route::post('/login', [ControladorAutenticacion::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::middleware(RegistroAbierto::class)->group(function () {
        Route::view('/registro', 'cuenta.formulario-acceso', ['registering' => true])->name('register');
        Route::post('/registro', [ControladorAutenticacion::class, 'register'])->middleware('throttle:5,1')->name('register.store');
    });

    Route::view('/recuperar-contrasena', 'cuenta.recuperar-contrasena')->name('password.request');
    Route::post('/recuperar-contrasena', [ControladorRecuperacion::class, 'solicitar'])
        ->middleware('throttle:5,1,solicitar-clave')->name('password.email');
    Route::get('/restablecer-contrasena', [ControladorRecuperacion::class, 'formulario'])->name('password.reset');
    Route::post('/restablecer-contrasena', [ControladorRecuperacion::class, 'restablecer'])
        ->middleware('throttle:5,1,restablecer-clave')->name('password.update');
});

Route::post('/logout', [ControladorAutenticacion::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/perfil', [ControladorUsuarios::class, 'index'])->name('profile.index');
    Route::get('/perfil/editar', [ControladorUsuarios::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ControladorUsuarios::class, 'update'])->name('profile.update');
    Route::redirect('/perfil/seguridad', '/perfil/editar#contrasena')->name('profile.security');
    Route::patch('/perfil/correo', [ControladorUsuarios::class, 'actualizarCorreo'])
        ->middleware('throttle:5,1')->name('profile.email');
    Route::patch('/perfil/contrasena', [ControladorUsuarios::class, 'actualizarContrasena'])
        ->middleware('throttle:5,1')->name('profile.password');
});

// Rutas de anuncios / marketplace.
// /listings muestra la pagina de anuncios.
Route::get('/listings', [ControladorAnuncios::class, 'index'])->name('listings.index');

// /listings/create muestra el formulario para crear un anuncio.
Route::get('/listings/create', [ControladorAnuncios::class, 'create'])->middleware('auth')->name('listings.create');

// POST /listings guarda el anuncio en la base de datos.
Route::post('/listings', [ControladorAnuncios::class, 'store'])
    ->middleware(['auth', 'throttle:10,1,publicar-anuncio'])->name('listings.store');

// Gestion privada. La ruta fija va antes de /listings/{listing}.
Route::middleware('auth')->group(function () {
    Route::get('/listings/mine', [ControladorAnuncios::class, 'mine'])->name('listings.mine');
    Route::get('/listings/{listing}/edit', [ControladorAnuncios::class, 'edit'])->name('listings.edit');
    Route::patch('/listings/{listing}', [ControladorAnuncios::class, 'update'])->name('listings.update');
    Route::patch('/listings/{listing}/availability', [ControladorAnuncios::class, 'updateAvailability'])
        ->name('listings.availability');
    Route::get('/favoritos', [ControladorFavoritos::class, 'index'])->name('favorites.index');
    Route::patch('/listings/{listing}/favorite', [ControladorFavoritos::class, 'update'])->name('favorites.update');
});

// /listings/{listing} muestra el detalle de un anuncio concreto.
Route::get('/listings/{listing}', [ControladorAnuncios::class, 'show'])->name('listings.show');

// Rutas de tradeos.
Route::get('/trades', [ControladorIntercambios::class, 'index'])->name('trades.index');
Route::get('/trades/create', [ControladorIntercambios::class, 'create'])->middleware('auth')->name('trades.create');
Route::post('/trades', [ControladorIntercambios::class, 'store'])
    ->middleware(['auth', 'throttle:10,1,publicar-intercambio'])->name('trades.store');
Route::middleware('auth')->group(function () {
    Route::get('/trades/mine', [ControladorIntercambios::class, 'mine'])->name('trades.mine');
    Route::patch('/trades/{trade}/availability', [ControladorIntercambios::class, 'updateAvailability'])
        ->name('trades.availability');
});

// La bandeja y los mensajes requieren una cuenta.
Route::middleware('auth')->group(function () {
    Route::get('/mensajes', [ControladorMensajes::class, 'index'])->name('messages.index');
    Route::get('/mensajes/{recipient}', [ControladorMensajes::class, 'show'])->name('messages.show');
    Route::patch('/mensajes/{recipient}/leidos', [ControladorMensajes::class, 'markRead'])->name('messages.read');
    Route::post('/mensajes/{recipient}', [ControladorMensajes::class, 'store'])
        ->middleware('throttle:20,1')->name('messages.store');
    Route::get('/soporte/chat', [ControladorSoporte::class, 'historial'])->name('support.chat');
    Route::post('/soporte/chat', [ControladorSoporte::class, 'enviar'])
        ->middleware('throttle:5,1,soporte')->name('support.send');
});

// Paginas informativas que se abren desde el footer.
// Cada ruta carga directamente una vista Blade, sin controlador.
// Importante: para que funcionen deben existir:
// resources/views/ayuda/preguntas-frecuentes.blade.php
// resources/views/ayuda/contacto.blade.php
// resources/views/ayuda/nosotros.blade.php
Route::view('/faq', 'ayuda.preguntas-frecuentes')->name('faq');
Route::view('/contacto', 'ayuda.contacto')->name('contacto');
Route::view('/nosotros', 'ayuda.nosotros')->name('nosotros');
