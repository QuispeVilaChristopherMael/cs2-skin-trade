<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\SkinController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/skins', [SkinController::class, 'index'])->name('catalog.index');
Route::get('/skins/create', [SkinController::class, 'create'])->name('skins.create');
Route::post('/skins', [SkinController::class, 'store'])->name('skins.store');
Route::get('/skins/{skin}', [SkinController::class, 'show'])->name('catalog.show');
Route::get('/skins/{skin}/edit', [SkinController::class, 'edit'])->name('skins.edit');
Route::put('/skins/{skin}', [SkinController::class, 'update'])->name('skins.update');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::post('/listings/{listing}/purchase', [ListingController::class, 'purchase'])->name('listings.purchase');
});

require __DIR__.'/auth.php';