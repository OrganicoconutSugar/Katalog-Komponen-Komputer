<?php

use App\Http\Controllers\Api\ComputerComponentController;
use App\Http\Controllers\Api\SanctumAuthController;
use Illuminate\Support\Facades\Route;

// Public Authentication Endpoints
Route::post('/register', [SanctumAuthController::class, 'register'])->name('api.register');
Route::post('/login', [SanctumAuthController::class, 'login'])->name('api.login');

// Public Resource Endpoints (Read-Only)
Route::get('/computer-components', [ComputerComponentController::class, 'index'])
    ->name('api.computer-components.index');
Route::get('/computer-components/{computerComponent}', [ComputerComponentController::class, 'show'])
    ->whereNumber('computerComponent')
    ->name('api.computer-components.show');

// Protected Endpoints (Laravel Sanctum Bearer Token)
Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/profile', [SanctumAuthController::class, 'profile'])->name('api.profile');
    Route::post('/logout', [SanctumAuthController::class, 'logout'])->name('api.logout');

    Route::post('/computer-components', [ComputerComponentController::class, 'store'])
        ->name('api.computer-components.store');
    Route::put('/computer-components/{computerComponent}', [ComputerComponentController::class, 'update'])
        ->whereNumber('computerComponent')
        ->name('api.computer-components.update');
    Route::patch('/computer-components/{computerComponent}', [ComputerComponentController::class, 'update'])
        ->whereNumber('computerComponent')
        ->name('api.computer-components.patch');
    Route::delete('/computer-components/{computerComponent}', [ComputerComponentController::class, 'destroy'])
        ->whereNumber('computerComponent')
        ->name('api.computer-components.destroy');
});
