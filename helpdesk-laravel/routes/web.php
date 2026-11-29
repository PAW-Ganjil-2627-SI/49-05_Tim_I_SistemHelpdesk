<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GangguanController;
use App\Http\Controllers\StatusLayananController;
use App\Http\Controllers\TeknisiController;
use Illuminate\Support\Facades\Route;

// =========================================================
// PUBLIK
// =========================================================

Route::view('/', 'templates.dashboard')->name('home');
Route::view('/dashboard', 'templates.dashboard')->name('dashboard');

Route::get('/daftar-gangguan', [GangguanController::class, 'daftar'])
    ->name('gangguan.daftar');

Route::get('/status-layanan', [StatusLayananController::class, 'index'])
    ->name('status.layanan');

// Modul D: Departemen & Aset PC
Route::view('/aset', 'modul d.index')->name('aset.index');

// Modul C: Knowledge Base / FAQ
Route::get('/faq', [FaqController::class, 'daftar'])
    ->name('faq.daftar');

// =========================================================
// GUEST
// =========================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.proses');
});

// =========================================================
// AUTH
// =========================================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // =====================================================
    // MODUL A: GANGGUAN
    // =====================================================

    Route::get('/gangguan', [GangguanController::class, 'index'])
        ->name('gangguan.index');

    Route::post('/gangguan', [GangguanController::class, 'store'])
        ->name('gangguan.store');

    Route::get('/gangguan/{gangguan}/edit', [GangguanController::class, 'edit'])
        ->name('gangguan.edit');

    Route::put('/gangguan/{gangguan}', [GangguanController::class, 'update'])
        ->name('gangguan.update');

    Route::delete('/gangguan/{gangguan}', [GangguanController::class, 'destroy'])
        ->name('gangguan.destroy');

    // =====================================================
    // MODUL B: TEKNISI & SUPPORT STAFF
    // =====================================================

    Route::get('/teknisi', [TeknisiController::class, 'daftar'])
        ->name('teknisi.index');

    Route::get('/daftar-teknisi', [TeknisiController::class, 'daftar'])
        ->name('teknisi.daftar');

    // Admin: Tambah dan Hapus Teknisi
    Route::middleware('role:admin')->group(function () {

        Route::get('/teknisi/tambah', [TeknisiController::class, 'tambah'])
            ->name('teknisi.tambah');

        Route::post('/teknisi', [TeknisiController::class, 'store'])
            ->name('teknisi.store');

        Route::delete('/teknisi/{teknisi}', [TeknisiController::class, 'destroy'])
            ->name('teknisi.destroy');
    });

    // Admin dan Teknisi: Edit Data
    Route::middleware('role:admin,teknisi')->group(function () {

        Route::get('/teknisi/{teknisi}/edit', [TeknisiController::class, 'edit'])
            ->name('teknisi.edit');

        Route::put('/teknisi/{teknisi}', [TeknisiController::class, 'update'])
            ->name('teknisi.update');
    });

    // =====================================================
    // MODUL C: KNOWLEDGE BASE / FAQ
    // =====================================================

    Route::get('/faq/tambah', [FaqController::class, 'create'])
        ->can('kelola-faq-baru')
        ->name('faq.create');

    Route::post('/faq', [FaqController::class, 'store'])
        ->can('kelola-faq-baru')
        ->name('faq.store');

    Route::middleware('role:admin,teknisi')->group(function () {

        Route::get('/faq/{faq}/edit', [FaqController::class, 'edit'])
            ->can('update', 'faq')
            ->name('faq.edit');

        Route::put('/faq/{faq}', [FaqController::class, 'update'])
            ->can('update', 'faq')
            ->name('faq.update');
    });

    Route::delete('/faq/{faq}', [FaqController::class, 'destroy'])
        ->middleware('role:admin')
        ->can('delete', 'faq')
        ->name('faq.destroy');
});