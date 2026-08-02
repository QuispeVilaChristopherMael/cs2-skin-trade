<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkinController;
use App\Http\Controllers\TradeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/skin-image', [SkinController::class, 'proxyImage'])->name('skin.image');

Route::get('/skins', [SkinController::class, 'index'])->name('skins.index');
Route::get('/skins/{skin}', [SkinController::class, 'show'])->name('skins.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
    Route::post('/listings/{listing}/purchase', [ListingController::class, 'purchase'])->name('listings.purchase');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/skins/{skin}/comprar', [TradeController::class, 'comprar'])->name('skins.comprar');
    Route::post('/saldo/recargar', [TradeController::class, 'recargarSaldo'])->name('saldo.recargar');
});

require __DIR__.'/auth.php';