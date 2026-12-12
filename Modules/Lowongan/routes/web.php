
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

use Modules\Lowongan\Http\Controllers\LowonganController;
use Modules\Lamaran\Http\Controllers\LamaranController;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');

    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('dashboard', DashboardController::class)
        ->name('dashboard');

    // CRUD Lowongan
    Route::resource('lowongan', LowonganController::class)
        ->names('lowongan');

    // CRUD Lamaran
    Route::resource('lamarans', LamaranController::class)
        ->names('lamaran');

    // Logout
    Route::post('logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
