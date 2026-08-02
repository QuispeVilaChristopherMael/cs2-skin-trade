<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkinController;
use App\Http\Controllers\TradeController;
use App\Models\Skin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/skin-image', [SkinController::class, 'proxyImage'])->name('skin.image');

Route::get('/skins', function () {
    $skins = Skin::all();

    return view('skins.index', compact('skins'));
})->name('skins.index');

Route::get('/skins/create', function () {
    return view('skins.create');
});

Route::get('/skins/1/edit', function () {
    return view('skins.edit');
});

Route::get('/skins/1', function () {
    $skin = [
        'name' => 'AK-47 | Redline',
        'weapon_type' => 'AK-47',
        'rarity' => 'Classified',
        'image' => 'https://community.cloudflare.steamstatic.com/economy/image/i0CoZ81Ui0m-9KwlBY1kBW9SFPWZQOFwFTk-1DBcoIvHY6NZFOx9khyIu5j65-i89agYbaTecXcXIeQmVLLDsbYXAzKPEs2Iv3ItPWQKlnKemzUpVOO9lRw27yUmIhryd8ZAeF0lZ_ekY0y3Y6xF6EVCU3bDwODP9EjaeC7QU8ELCiPTJ7hStvvyVdVw6RcZ7YIA/360fx360f',
    ];
    return view('skins.show', compact('skin'));
});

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