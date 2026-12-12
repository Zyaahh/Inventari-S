<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ===== POV USER ===== //
Route::get('/', [PengajuanController::class, 'homeUser'])->name('user.home');
Route::get('/katalog', [PengajuanController::class, 'katalogUser'])->name('user.katalog-barang');
Route::get('/peminjaman/ajukan', [PengajuanController::class, 'createUser'])->name('user.peminjaman.create');
Route::post('/peminjaman/ajukan', [PengajuanController::class, 'storeUser'])->name('user.peminjaman.store');
Route::get('/peminjaman/riwayat', [PengajuanController::class, 'riwayatUser'])->name('user.peminjaman.riwayat');

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // CRUD Pendataan Barang (/admin/barang)
    Route::resource('barang', BarangController::class)->except(['show']);
    // Daftar Peminjaman + Aksi Setujui & Tolak (/admin/peminjaman)
    Route::get('/peminjaman', [PengajuanController::class, 'index'])->name('peminjaman.index');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});