<?php

use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('teknisi.daftar')
        : redirect()->route('login');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

    // Registrasi User
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.proses');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Semua role boleh melihat daftar teknisi
    Route::get('/daftar-teknisi', [TeknisiController::class, 'daftar'])
        ->name('teknisi.daftar');

    // Hanya Admin boleh Tambah dan Hapus
    Route::middleware('role:admin')->group(function () {

        Route::get('/tambah-teknisi', [TeknisiController::class, 'tambah'])
            ->name('teknisi.tambah');

        Route::post('/teknisi', [TeknisiController::class, 'store'])
            ->name('teknisi.store');

        Route::delete('/teknisi/{teknisi}', [TeknisiController::class, 'destroy'])
            ->name('teknisi.destroy');
    });

    // Admin dan Teknisi boleh Edit dan Update
    Route::middleware('role:admin,teknisi')->group(function () {

        Route::get('/teknisi/{teknisi}/edit', [TeknisiController::class, 'edit'])
            ->name('teknisi.edit');

        Route::put('/teknisi/{teknisi}', [TeknisiController::class, 'update'])
            ->name('teknisi.update');
    });

});
