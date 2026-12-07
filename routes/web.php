<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Versi Baru + Legacy Non-Auth
|--------------------------------------------------------------------------
| - Login/Register/Logout: TIDAK DIUBAH (sudah benar)
| - /            : HomeController (baru)
| - /rekomendasi : RekomendasiController (baru, wajib login)
| - /dashboard, /hasil-rekomendasi, /admin/*: dipertahankan (legacy)
*/

// ===== BERANDA =====
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== AUTENTIKASI (JANGAN DIUBAH) =====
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

// ===== LEGACY NON-AUTH (DIPERTAHANKAN) =====
Route::get('/hasil-rekomendasi', fn () => view('pages.result'));
Route::get('/dashboard',         fn () => view('pages.dashboard'));

// ===== ADMIN (DIPERBAIKI & DIAMANKAN) =====
// Ditambahkan middleware 'auth' dan 'admin' agar tidak bisa diakses sembarangan
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',  fn () => view('admin.dashboard'))->name('dashboard');
    Route::get('/smartphone', fn () => view('admin.smartphone'))->name('smartphone');
    Route::get('/kriteria',   fn () => view('admin.kriteria'))->name('kriteria');
    
    // Catatan: Anda bisa menambahkan route admin lainnya di sini (seperti /pengguna, /riwayat, dll)
    // contoh: Route::get('/pengguna', fn () => view('admin.pengguna'))->name('pengguna');
});