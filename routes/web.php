<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

// ===== BERANDA =====
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== AUTENTIKASI =====
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== REKOMENDASI BARU (AHP–SAW) =====
Route::middleware('auth')->prefix('rekomendasi')->name('rekomendasi.')->group(function () {
    Route::get('/',              [RekomendasiController::class, 'index'])->name('index');
    Route::post('/jenis',        [RekomendasiController::class, 'prosesJenis'])->name('jenis');
    Route::post('/kustom',       [RekomendasiController::class, 'prosesKustom'])->name('kustom');
    Route::get('/hasil/{id}',    [RekomendasiController::class, 'hasil'])->whereNumber('id')->name('hasil');
    Route::delete('/{id}',       [RekomendasiController::class, 'destroy'])->whereNumber('id')->name('hapus');
});

// ===== ADMIN (Proteksi Langsung) =====
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/smartphone', function () {
        if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
        return view('admin.smartphone');
    })->name('smartphone');

    Route::get('/kriteria', function () {
        if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
        return view('admin.kriteria');
    })->name('kriteria');
});