<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WishlistController;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;

Route::get('/', [GameController::class, 'index'])->name('home');

Route::get('/game/{id}', [GameController::class, 'show'])
    ->whereNumber('id')
    ->name('games.show');

Route::get('/wishlist', function () {
    return view('wishlist');
})->name('wishlist');

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::resource('games', GameController::class)
        ->except(['index', 'show']);
}); 

Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/{game}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{game}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});


require __DIR__.'/auth.php';
