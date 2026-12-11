<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClaimController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\MapController;
use App\Http\Controllers\Api\SatpamController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::get('/items', [ItemController::class, 'index']);
    Route::get('/items/{item}', [ItemController::class, 'show']);
    Route::get('/map/items', [MapController::class, 'items']);

    Route::middleware(['auth:sanctum', 'active'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        Route::middleware('role:user,satpam')->group(function () {
            Route::post('/items', [ItemController::class, 'store']);
        });

        Route::middleware('role:user')->group(function () {
            Route::patch('/items/{item}', [ItemController::class, 'update']);
            Route::get('/my-items', [ItemController::class, 'myItems']);

            Route::post('/items/{item}/claims', [ClaimController::class, 'store'])->middleware('throttle:claims');
            Route::get('/my-claims', [ClaimController::class, 'myClaims']);
            Route::get('/my-claims/{claim}', [ClaimController::class, 'show']);
            Route::post('/my-claims/{claim}/confirm-receipt', [ClaimController::class, 'confirmReceipt']);
        });

        Route::middleware('role:satpam')->prefix('satpam')->group(function () {
            Route::get('/items/pending', [SatpamController::class, 'pendingItems']);
            Route::patch('/items/{item}/verify', [SatpamController::class, 'verifyItem']);
            Route::post('/items/{item}/receive', [SatpamController::class, 'receiveItem']);

            Route::get('/claims', [SatpamController::class, 'claims']);
            Route::patch('/claims/{claim}/review', [SatpamController::class, 'reviewClaim']);
            Route::post('/claims/{claim}/handover', [SatpamController::class, 'handover']);
            Route::post('/handovers/{handover}/resolve-dispute', [SatpamController::class, 'resolveDispute']);
        });

        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::get('/users', [AdminController::class, 'users']);
            Route::patch('/users/{user}/verify', [AdminController::class, 'verifyUser']);
            Route::patch('/users/{user}/status', [AdminController::class, 'updateUserStatus']);
            Route::get('/statistics', [AdminController::class, 'statistics']);
        });
    });
});
