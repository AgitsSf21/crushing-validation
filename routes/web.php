<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\LoginAJIController;
use App\Http\Controllers\Auth\UsersController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\PullingController;
use App\Http\Controllers\LeaderController;
use App\Http\Controllers\MarisController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\MasterPartController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

// SSO Portal Utama AJI (Standar PFMEA)
Route::get('/loginPortalAJI', [LoginAJIController::class, 'showLoginPortal'])->name('EHS.Patrol.showLoginPortal');
Route::post('/loginPortalAJI', [LoginAJIController::class, 'loginPortalAJI'])->name('EHS.Patrol.loginPortalAJI');
Route::post('/updateDataAPI', [LoginAJIController::class, 'updateDataAPI']);
Route::get('/to-portal', [UsersController::class, 'toPortal'])->name('to.portal');

// Protected Routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Production (Operator, Admin, Leader, Viewer)
    Route::middleware(['role:operator,admin,leader,viewer'])->prefix('production')->name('production.')->group(function () {
        Route::get('/', [ProductionController::class, 'index'])->name('index');
        Route::post('/draft/add', [ProductionController::class, 'addDraftItem'])->name('draft.add');
        Route::delete('/draft/{id}', [ProductionController::class, 'removeDraftItem'])->name('draft.remove');
        Route::post('/submit', [ProductionController::class, 'submitTicket'])->name('submit');
        Route::get('/ticket/{ticketNumber}', [ProductionController::class, 'ticketDetail'])->name('detail');
    });

    // Pulling (Pulling, Admin, Leader, Viewer)
    Route::middleware(['role:pulling,admin,leader,viewer'])->prefix('pulling')->name('pulling.')->group(function () {
        Route::get('/', [PullingController::class, 'index'])->name('index');
        Route::get('/verify/{ticketNumber}', [PullingController::class, 'verify'])->name('verify');
        Route::post('/item/{id}/validate', [PullingController::class, 'validateItem'])->name('item.validate');
        Route::post('/escalate/{ticketNumber}', [PullingController::class, 'escalateToLeader'])->name('escalate');
        Route::post('/photo/{ticketNumber}', [PullingController::class, 'uploadPhoto'])->name('photo.upload');
        Route::post('/complete/{ticketNumber}', [PullingController::class, 'completePulling'])->name('complete');
    });

    // Leader (Leader, Admin, Viewer)
    Route::middleware(['role:leader,admin,viewer'])->prefix('leader')->name('leader.')->group(function () {
        Route::get('/', [LeaderController::class, 'index'])->name('index');
        Route::get('/review/{ticketNumber}', [LeaderController::class, 'review'])->name('review');
        Route::post('/item/{id}/qty', [LeaderController::class, 'updateItemQty'])->name('item.qty');
        Route::delete('/item/{id}', [LeaderController::class, 'deleteItem'])->name('item.delete');
        Route::post('/approve/{ticketNumber}', [LeaderController::class, 'approve'])->name('approve');
    });

    // MARIS (MARIS, Admin, Viewer)
    Route::middleware(['role:maris,admin,viewer'])->prefix('maris')->name('maris.')->group(function () {
        Route::get('/', [MarisController::class, 'index'])->name('index');
        Route::post('/input/{ticketNumber}', [MarisController::class, 'inputMarisNumber'])->name('input');
        Route::post('/close-period', [MarisController::class, 'closePeriod'])->name('close_period');
    });

    // Monitoring (Semua Role)
    Route::prefix('monitoring')->name('monitoring.')->group(function () {
        Route::get('/', [MonitoringController::class, 'index'])->name('index');
        Route::get('/detail/{ticketNumber}', [MonitoringController::class, 'detail'])->name('detail');
    });

    // Master Parts (Admin, MARIS, Viewer)
    Route::middleware(['role:admin,maris,viewer'])->prefix('master-parts')->name('master_parts.')->group(function () {
        Route::get('/', [MasterPartController::class, 'index'])->name('index');
        Route::post('/store', [MasterPartController::class, 'store'])->name('store');
    });

    // User Management (Admin Only)
    Route::middleware(['role:admin'])->prefix('members')->name('members.')->group(function () {
        Route::get('/', [MemberController::class, 'index'])->name('index');
        Route::post('/store', [MemberController::class, 'store'])->name('store');
        Route::post('/toggle/{id}', [MemberController::class, 'toggleActive'])->name('toggle');
    });

    // Reports (Semua Role)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export-csv', [ReportController::class, 'exportCsv'])->name('export_csv');
    });
});
