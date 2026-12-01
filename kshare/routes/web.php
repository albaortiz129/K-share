<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Pagina principal de la web.
// Usa HomeController porque el inicio no solo muestra HTML:
// tambien necesita recibir los ultimos anuncios publicados.
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.form', ['registering' => false])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::view('/registro', 'auth.form', ['registering' => true])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::view('/perfil', 'profile.index')->name('profile.index');
    Route::get('/perfil/editar', [UserController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [UserController::class, 'update'])->name('profile.update');
});

// Rutas de anuncios / marketplace.
// /listings muestra la pagina de anuncios.
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');

// /listings/create muestra el formulario para crear un anuncio.
Route::get('/listings/create', [ListingController::class, 'create'])->middleware('auth')->name('listings.create');

// POST /listings guarda el anuncio en la base de datos.
Route::post('/listings', [ListingController::class, 'store'])->middleware('auth')->name('listings.store');

// Gestion privada. La ruta fija va antes de /listings/{listing}.
Route::middleware('auth')->group(function () {
    Route::get('/listings/mine', [ListingController::class, 'mine'])->name('listings.mine');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::patch('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::patch('/listings/{listing}/availability', [ListingController::class, 'updateAvailability'])
        ->name('listings.availability');
    Route::get('/favoritos', [WishlistController::class, 'index'])->name('favorites.index');
    Route::patch('/listings/{listing}/favorite', [WishlistController::class, 'update'])->name('favorites.update');
});

// /listings/{listing} muestra el detalle de un anuncio concreto.
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');

// Rutas de tradeos.
Route::get('/trades', [TradeController::class, 'index'])->name('trades.index');
Route::get('/trades/create', [TradeController::class, 'create'])->middleware('auth')->name('trades.create');
Route::post('/trades', [TradeController::class, 'store'])->middleware('auth')->name('trades.store');
Route::middleware('auth')->group(function () {
    Route::get('/trades/mine', [TradeController::class, 'mine'])->name('trades.mine');
    Route::patch('/trades/{trade}/availability', [TradeController::class, 'updateAvailability'])
        ->name('trades.availability');
});

// La bandeja y los mensajes requieren una cuenta.
Route::middleware('auth')->group(function () {
    Route::get('/mensajes', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/mensajes/{recipient}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/mensajes/{recipient}', [MessageController::class, 'store'])
        ->middleware('throttle:20,1')->name('messages.store');
});

// Paginas informativas que se abren desde el footer.
// Cada ruta carga directamente una vista Blade, sin controlador.
// Importante: para que funcionen deben existir:
// resources/views/support/faq.blade.php
// resources/views/support/contacto.blade.php
// resources/views/support/nosotros.blade.php
Route::view('/faq', 'support.faq')->name('faq');
Route::view('/contacto', 'support.contacto')->name('contacto');
Route::view('/nosotros', 'support.nosotros')->name('nosotros');
