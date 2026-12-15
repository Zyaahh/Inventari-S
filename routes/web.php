<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== URL KHUSUS LOGIN ADMIN (/admin/login) ===== //
Route::get('/admin/login', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        abort(403, 'Akun ini tidak memiliki akses Admin.');
    }

    return view('auth.login');
})->name('admin.login');

Route::post('/admin/login', [AuthenticatedSessionController::class, 'storeAdmin'])
    ->middleware('guest')
    ->name('admin.login.store');

// ===== REDIRECT SETELAH LOGIN / REGISTER (/dashboard) ===== //
Route::get('/dashboard', function (Request $request) {
    if ($request->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('register');
})->middleware('auth')->name('dashboard');

// ===== POV USER (WAJIB LOGIN / REGISTER DULU) ===== //
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/home', [PengajuanController::class, 'homeUser'])->name('user.home');
    Route::get('/katalog', [PengajuanController::class, 'katalogUser'])->name('user.katalog-barang');
    Route::get('/peminjaman/ajukan', [PengajuanController::class, 'createUser'])->name('user.peminjaman.create');
    Route::post('/peminjaman/ajukan', [PengajuanController::class, 'storeUser'])->name('user.peminjaman.store');
    Route::get('/peminjaman/riwayat', [PengajuanController::class, 'riwayatUser'])->name('user.peminjaman.riwayat');
    // Detail peminjaman
    Route::get('/peminjaman/{pengajuan}/detail', [PengajuanController::class, 'detailUser'])
        ->name('user.peminjaman.detail');
    // Pengguna menyelesaikan peminjaman
    Route::post('/peminjaman/{pengajuan}/selesai', [PengajuanController::class, 'selesaiUser'])
        ->name('user.peminjaman.selesai');

    // Profile POV User (menggunakan POST, tanpa PATCH)
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [UserProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV ADMIN (WAJIB LOGIN & ROLE ADMIN VIA RoleMiddleware) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('barang', BarangController::class)->except(['show']);
    Route::get('/peminjaman', [PengajuanController::class, 'index'])->name('peminjaman.index');
    // Persetujuan dan penolakan pengajuan
    Route::post('/peminjaman/{pengajuan}/setujui', [PengajuanController::class, 'setujui'])
        ->name('peminjaman.setujui');
    Route::post('/peminjaman/{pengajuan}/tolak', [PengajuanController::class, 'tolak'])
        ->name('peminjaman.tolak');
    // konfirmasi pengembalian
    Route::post('/peminjaman/{pengajuan}/konfirmasi-pengembalian', [PengajuanController::class, 'konfirmasiPengembalian'])
    ->name('peminjaman.konfirmasi-pengembalian');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';