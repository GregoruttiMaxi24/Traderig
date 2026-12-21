<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TradeOfferController;
use App\Http\Controllers\UserProfileController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminListingController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/productos', [ListingController::class, 'index'])
    ->name('listings.index');
// Detalle de publicación y página pública del vendedor.
Route::get('/publicaciones/{listing}', [ListingController::class, 'show'])
    ->whereNumber('listing')->name('listings.show');
Route::get('/subastas/{auction}/estado', [AuctionController::class, 'state'])
    ->whereNumber('auction')->name('auctions.state');
Route::get('/vendedores/{user}', [UserProfileController::class, 'show'])
    ->whereNumber('user')->name('users.show');

// Solo para visitantes (si ya ingresaste, te lleva al inicio)
Route::middleware('guest')->group(function () {
    Route::get('/registro', [RegisterController::class, 'show'])->name('register');
    Route::post('/registro', [RegisterController::class, 'store']);

    Route::get('/ingresar', [LoginController::class, 'show'])->name('login');
    Route::post('/ingresar', [LoginController::class, 'store']);
});

// Solo para usuarios con sesión y cuenta activa
Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::post('/salir', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/perfil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/publicaciones/crear', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/publicaciones', [ListingController::class, 'store'])->name('listings.store');

    // (mis publicaciones) 
    Route::get('/mis-publicaciones', [ListingController::class, 'myListings'])
        ->name('listings.mine');

    //EDITAR publicaciones
    Route::get('/publicaciones/{listing}/editar', [ListingController::class, 'edit'])
        ->whereNumber('listing')
        ->name('listings.edit');
    Route::post('/publicaciones/{listing}/editar', [ListingController::class, 'update'])
        ->whereNumber('listing')
        ->name('listings.update');

    // ELIMINAR
    Route::get('/publicaciones/{listing}/eliminar', [ListingController::class, 'delete'])
        ->whereNumber('listing')
        ->name('listings.delete');
    Route::post('/publicaciones/{listing}/eliminar', [ListingController::class, 'destroy'])
        ->whereNumber('listing')
        ->name('listings.destroy');
        
        // -- pujas en subastas ---
    Route::post('/subastas/{auction}/pujas', [BidController::class, 'store'])
        ->whereNumber('auction')
        ->name('auctions.bids.store');    

  // ---- Chat privado -------------
Route::get('/chats', [ChatController::class, 'index'])
    ->name('chats.index');

Route::get('/chats/lista', [ChatController::class, 'list'])
    ->name('chats.list');

Route::get('/chats/{conversation}', [ChatController::class, 'show'])
    ->whereNumber('conversation')
    ->name('chats.show');

Route::get('/chats/{conversation}/mensajes', [ChatController::class, 'messages'])
    ->whereNumber('conversation')
    ->name('chats.messages');

Route::get('/chats/{conversation}/propuesta', [ChatController::class, 'offer'])
    ->whereNumber('conversation')
    ->name('chats.offer');

Route::post('/chats/{conversation}/mensajes', [ChatController::class, 'send'])
    ->whereNumber('conversation')
    ->name('chats.send');

    // -- intercambios ---
    Route::get('/publicaciones/{listing}/intercambio', [TradeOfferController::class, 'create'])
        ->whereNumber('listing')
        ->name('trade-offers.create');

    Route::post('/publicaciones/{listing}/intercambio', [TradeOfferController::class, 'store'])
        ->whereNumber('listing')
        ->name('trade-offers.store');

    Route::post('/propuestas/{tradeOffer}/rechazar', [TradeOfferController::class, 'reject'])
        ->whereNumber('tradeOffer')
        ->name('trade-offers.reject');

    Route::post('/propuestas/{tradeOffer}/cancelar', [TradeOfferController::class, 'cancel'])
        ->whereNumber('tradeOffer')
        ->name('trade-offers.cancel');    

    Route::get('/propuestas/{tradeOffer}/aceptar', [TradeOfferController::class, 'confirmAccept'])
    ->whereNumber('tradeOffer')
    ->name('trade-offers.confirm');

    Route::post('/propuestas/{tradeOffer}/aceptar', [TradeOfferController::class, 'accept'])
    ->whereNumber('tradeOffer')
    ->name('trade-offers.accept');    

    // Solo administradores
    Route::middleware(EnsureUserIsAdmin::class)->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');

        Route::get('/usuarios', [AdminUserController::class, 'index'])->name('admin.users.index');
        
        Route::post('/usuarios/{user}/bloqueo', [AdminUserController::class, 'toggleBlock'])
            ->whereNumber('user')
            ->name('admin.users.block');
        
        Route::get('/publicaciones', [AdminListingController::class, 'index'])
            ->name('admin.listings.index');    
    });

});
