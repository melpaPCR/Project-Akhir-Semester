<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController, AuthController, ReservasiController};
use App\Http\Controllers\Admin\{DashboardController, MejaController, MenuController, ReservasiAdminController, PesananAdminController};

// --- HALAMAN PUBLIC / GUEST ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu.public');
Route::get('/cek-meja', [HomeController::class, 'cekMeja'])->name('meja.cek');

// --- AUTH (LOGIN & REGISTRASI) ---
Route::get('/login', [AuthController::class, 'showAuthForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- HALAMAN PELANGGAN ---
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/{id}/pesan-menu', [ReservasiController::class, 'pesanMenu'])->name('reservasi.pesanMenu');
    Route::post('/reservasi/{id}/pesan-menu', [ReservasiController::class, 'simpanMenu'])->name('reservasi.simpanMenu');
    Route::get('/reservasi/{id}/pembayaran', [ReservasiController::class, 'pembayaran'])->name('reservasi.pembayaran');
    Route::post('/reservasi/{id}/pembayaran', [ReservasiController::class, 'prosesPembayaran'])->name('reservasi.prosesPembayaran');
    Route::get('/riwayat', [ReservasiController::class, 'riwayat'])->name('reservasi.riwayat');
});

// --- HALAMAN ADMIN ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/meja', MejaController::class);
    Route::resource('/menu', MenuController::class);
    Route::get('/reservasi', [ReservasiAdminController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{id}/konfirmasi', [ReservasiAdminController::class, 'konfirmasi'])->name('reservasi.konfirmasi');
    Route::get('/pesanan', [PesananAdminController::class, 'index'])->name('pesanan.index');
    Route::delete('/pesanan/{id}', [PesananAdminController::class, 'destroy'])->name('pesanan.destroy');
});