<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DirektoriController;
use App\Http\Controllers\AdminRuangController;
use App\Http\Controllers\AuthController;

// Halaman publik
Route::get('/', [DirektoriController::class, 'index'])
    ->name('direktori.index');

Route::get('/ruang/{ruang}', [DirektoriController::class, 'show'])
    ->name('direktori.show');

// Login admin
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');
});

// Logout
Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Semua pengelolaan data wajib login admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('ruang', AdminRuangController::class)
            ->except(['show']);
    });