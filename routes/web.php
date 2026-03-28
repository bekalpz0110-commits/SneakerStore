<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SneakerController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/
Route::get('/', [SneakerController::class, 'index'])->name('home');
Route::get('/sneakers/search', [SneakerController::class, 'search'])->name('sneakers.search');
Route::get('/categoria/{categoria}', [SneakerController::class, 'category'])->name('sneakers.category');

// Carrito público (sin necesidad de login)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{sneaker}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

/*
|--------------------------------------------------------------------------
| Rutas de Administración (Solo Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/sneakers/create', [SneakerController::class, 'create'])->name('sneakers.create');
    Route::post('/sneakers', [SneakerController::class, 'store'])->name('sneakers.store');
    Route::get('/sneakers/{sneaker}/edit', [SneakerController::class, 'edit'])->name('sneakers.edit');
    Route::put('/sneakers/{sneaker}', [SneakerController::class, 'update'])->name('sneakers.update');
    Route::delete('/sneakers/{sneaker}', [SneakerController::class, 'destroy'])->name('sneakers.destroy');
});

/*
|--------------------------------------------------------------------------
| Rutas de Usuario Autenticado
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';