<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\Admin\MonitoringController as AdminMonitoringController;
use App\Http\Controllers\Admin\StorageLocationController as AdminStorageLocationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemCatalogController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Satpam\ActivityController as SatpamActivityController;
use App\Http\Controllers\Satpam\ClaimReviewController as SatpamClaimReviewController;
use App\Http\Controllers\Satpam\DashboardController as SatpamDashboardController;
use App\Http\Controllers\Satpam\HandoverController as SatpamHandoverController;
use App\Http\Controllers\Satpam\StorageController as SatpamStorageController;
use App\Http\Controllers\Satpam\VerificationController as SatpamVerificationController;
use App\Http\Controllers\User\ClaimController as UserClaimController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ReportController as UserReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/items', [ItemCatalogController::class, 'index'])->name('items.index');
Route::get('/items/{item}', [ItemCatalogController::class, 'show'])->name('items.show');
Route::get('/map', [MapController::class, 'index'])->name('map.index');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/account-status', [AuthController::class, 'accountStatus'])->name('account.status');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        return redirect()->route(match (true) {
            $user->isAdmin() => 'admin.dashboard',
            $user->isSatpam() => 'satpam.dashboard',
            default => 'user.dashboard',
        });
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::get('/claim-evidences/{evidence}/download', [ItemCatalogController::class, 'downloadEvidence'])
        ->name('evidences.download');

    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        Route::get('/reports', [UserReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/create', [UserReportController::class, 'create'])->name('reports.create');
        Route::post('/reports', [UserReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/{item}/edit', [UserReportController::class, 'edit'])->name('reports.edit');
        Route::put('/reports/{item}', [UserReportController::class, 'update'])->name('reports.update');
        Route::post('/reports/{item}/cancel', [UserReportController::class, 'cancel'])->name('reports.cancel');
        Route::post('/reports/{item}/resolve', [UserReportController::class, 'resolveSelf'])->name('reports.resolve');

        Route::get('/claims', [UserClaimController::class, 'index'])->name('claims.index');
        Route::get('/items/{item}/claim', [UserClaimController::class, 'create'])->name('claims.create');
        Route::post('/items/{item}/claims', [UserClaimController::class, 'store'])
            ->middleware('throttle:claims')
            ->name('claims.store');
        Route::get('/claims/{claim}', [UserClaimController::class, 'show'])->name('claims.show');
        Route::post('/claims/{claim}/cancel', [UserClaimController::class, 'cancel'])->name('claims.cancel');
        Route::post('/claims/{claim}/confirm-receipt', [UserClaimController::class, 'confirmReceipt'])->name('claims.confirm');
        Route::post('/claims/{claim}/dispute', [UserClaimController::class, 'reportDispute'])->name('claims.dispute');
    });

    Route::middleware('role:satpam')->prefix('satpam')->name('satpam.')->group(function () {
        Route::get('/', [SatpamDashboardController::class, 'index'])->name('dashboard');

        Route::get('/verifications', [SatpamVerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifications/{item}', [SatpamVerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{item}', [SatpamVerificationController::class, 'verify'])->name('verifications.verify');

        Route::get('/awaiting-deposit', [SatpamStorageController::class, 'awaitingDeposit'])->name('storage.awaiting');
        Route::get('/storage', [SatpamStorageController::class, 'index'])->name('storage.index');
        Route::post('/storage/{item}/receive', [SatpamStorageController::class, 'receive'])->name('storage.receive');
        Route::get('/found/create', [SatpamStorageController::class, 'createFound'])->name('storage.create-found');
        Route::post('/found', [SatpamStorageController::class, 'storeFound'])->name('storage.store-found');

        Route::get('/claims', [SatpamClaimReviewController::class, 'index'])->name('claims.index');
        Route::get('/claims/{claim}', [SatpamClaimReviewController::class, 'show'])->name('claims.show');
        Route::post('/claims/{claim}/review', [SatpamClaimReviewController::class, 'review'])->name('claims.review');
        Route::post('/claims/{claim}/cancel', [SatpamClaimReviewController::class, 'cancel'])->name('claims.cancel');

        Route::get('/handovers', [SatpamHandoverController::class, 'index'])->name('handovers.index');
        Route::post('/handovers/{claim}', [SatpamHandoverController::class, 'store'])->name('handovers.store');
        Route::post('/handovers/{handover}/resolve-dispute', [SatpamHandoverController::class, 'resolveDispute'])->name('handovers.resolve-dispute');

        Route::get('/activities', [SatpamActivityController::class, 'index'])->name('activities.index');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/users/verifications', [AdminUserController::class, 'verifications'])->name('users.verifications');
        Route::post('/users/{user}/verify', [AdminUserController::class, 'verify'])->name('users.verify');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');

        Route::get('/satpam', [AdminUserController::class, 'satpamIndex'])->name('satpam.index');
        Route::post('/satpam', [AdminUserController::class, 'storeSatpam'])->name('satpam.store');

        Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('locations', AdminLocationController::class)->except(['create', 'show', 'edit']);
        Route::resource('storage-locations', AdminStorageLocationController::class)->except(['create', 'show', 'edit']);

        Route::get('/monitoring/items', [AdminMonitoringController::class, 'items'])->name('monitoring.items');
        Route::get('/monitoring/claims', [AdminMonitoringController::class, 'claims'])->name('monitoring.claims');
        Route::get('/monitoring/handovers', [AdminMonitoringController::class, 'handovers'])->name('monitoring.handovers');
        Route::get('/monitoring/logs', [AdminMonitoringController::class, 'activityLogs'])->name('monitoring.logs');
        Route::get('/monitoring/reports', [AdminMonitoringController::class, 'reports'])->name('monitoring.reports');
        Route::get('/monitoring/reports/export', [AdminMonitoringController::class, 'exportCsv'])->name('monitoring.export');
        Route::get('/map', [AdminMonitoringController::class, 'map'])->name('map.index');
        Route::get('/map/geojson', [AdminMonitoringController::class, 'mapGeoJson'])->name('map.geojson');
    });
});
