<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Redirigir raíz al login
Route::get('/', fn() => redirect()->route('login'));

// Rutas de autenticación (sin middleware auth)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas protegidas (requieren autenticación)
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inventario
    Route::resource('inventory', InventoryController::class);
    Route::patch('/inventory/{inventory}/adjust-quantity', [InventoryController::class, 'adjustQuantity'])
        ->name('inventory.adjust-quantity');

    // Reservas
    Route::resource('reservations', ReservationController::class);
    Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])
        ->name('reservations.status');
});
