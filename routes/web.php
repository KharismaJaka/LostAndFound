<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ItemController::class, 'dashboard'])->name('dashboard');

    Route::get('/items', [ItemController::class, 'index'])->name('items.index');

    Route::middleware('role:user')->group(function () {
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');

        Route::get('/items/{item}/claim', [ClaimController::class, 'create'])->name('claims.create');
        Route::post('/items/{item}/claims', [ClaimController::class, 'store'])->name('claims.store');
    });

    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/claims', [AdminController::class, 'claims'])->name('admin.claims');
        Route::put('/claims/{claim}', [AdminController::class, 'updateClaim'])->name('admin.claims.update');
    });
});
