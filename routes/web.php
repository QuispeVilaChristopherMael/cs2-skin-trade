<?php

use App\Http\Controllers\Admin\BugReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkinController;
use App\Http\Controllers\TradeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
|
| Vistas accesibles para visitantes y usuarios no autenticados.
|
*/
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/skin-image', [SkinController::class, 'proxyImage'])->name('skin.image');

Route::get('/skins', [SkinController::class, 'index'])->name('catalog.index');
Route::get('/skins/{skin}', [SkinController::class, 'show'])->name('catalog.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rutas autenticadas
|--------------------------------------------------------------------------
|
| Requieren autenticación del usuario para gestionar inventario, perfil,
| listados de venta y operaciones de trading.
|
*/
Route::middleware('auth')->group(function () {
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/reportar', [InventoryController::class, 'store'])->name('inventory.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::post('/listings/{listing}/purchase', [ListingController::class, 'purchase'])->name('listings.purchase');

    Route::post('/skins/{skin}/comprar', [TradeController::class, 'comprar'])->name('skins.comprar');
    Route::post('/saldo/recargar', [TradeController::class, 'recargarSaldo'])->name('saldo.recargar');
});

/*
|--------------------------------------------------------------------------
| Rutas de administración
|--------------------------------------------------------------------------
|
| Backoffice para gestión de reportes y CRUD de skins. Solo accesible para
| usuarios autenticados y administradores.
|
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/bug-reports', [BugReportController::class, 'index'])->name('bug-reports.index');
    Route::get('/bug-reports/create', [BugReportController::class, 'create'])->name('bug-reports.create');
    Route::post('/bug-reports', [BugReportController::class, 'store'])->name('bug-reports.store');
    Route::get('/bug-reports/{bugReport}', [BugReportController::class, 'show'])->name('bug-reports.show');
    Route::patch('/bug-reports/{bugReport}', [BugReportController::class, 'update'])->name('bug-reports.update');
    Route::delete('/bug-reports/{bugReport}', [BugReportController::class, 'destroy'])->name('bug-reports.destroy');

    Route::get('/skins', [SkinController::class, 'index'])->name('skins.index');
    Route::get('/skins/create', [SkinController::class, 'create'])->name('skins.create');
    Route::post('/skins', [SkinController::class, 'store'])->name('skins.store');
    Route::get('/skins/{skin}', [SkinController::class, 'show'])->name('skins.show');
    Route::get('/skins/{skin}/edit', [SkinController::class, 'edit'])->name('skins.edit');
    Route::put('/skins/{skin}', [SkinController::class, 'update'])->name('skins.update');
});

require __DIR__.'/auth.php';