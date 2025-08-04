<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth.session')->group(function () {
    Route::get('/dashboard', [InventoryController::class, 'dashboard'])->name('dashboard');
    Route::get('/transfer', [InventoryController::class, 'showTransfer'])->name('transfer');
    Route::post('/transfer', [InventoryController::class, 'processTransfer'])->name('transfer.submit');
    Route::get('/receive-po', [InventoryController::class, 'showReceivePO'])->name('receive.po');
    Route::post('/receive-po', [InventoryController::class, 'processReceivePO'])->name('receive.po.submit');
    Route::get('/wholesale', [InventoryController::class, 'showWholesale'])->name('wholesale');
    Route::post('/wholesale', [InventoryController::class, 'processWholesale'])->name('wholesale.submit');
    Route::get('/logs', [InventoryController::class, 'showLogs'])->name('logs');
});
