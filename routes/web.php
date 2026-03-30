<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\PeminjamanController as UserPeminjaman;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjaman;
use App\Http\Controllers\Admin\PengembalianController as AdminPengembalian;
use App\Http\Controllers\User\PengembalianController as UserPengembalian;
use App\Http\Controllers\User\UlasanController as UserUlasan;
use App\Http\Controllers\Admin\UlasanController as AdminUlasan;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboard;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjaman;
use App\Http\Controllers\Petugas\PengembalianController as PetugasPengembalian;
use App\Http\Controllers\User\KoleksiController as UserKoleksi;



// =====================
// ROOT
// =====================
Route::get('/', function () {
    return redirect()->route('login');
});

// =====================
// LOGIN TERPADU
// =====================
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// =====================
// REGISTER USER
// =====================
Route::get('/register', [UserAuthController::class, 'showRegister'])->name('user.register');
Route::post('/register', [UserAuthController::class, 'register']);

// =====================
// ADMIN ROUTES
// =====================
Route::prefix('admin')->name('admin.')->middleware('auth.admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('buku', BukuController::class);
    Route::resource('kategori', KategoriController::class)->except(['create', 'edit', 'show']);
    Route::resource('user', UserController::class)->only(['index', 'destroy']);
    Route::resource('petugas', PetugasController::class)->only(['index', 'store', 'destroy']);

    // peminjaman 
    Route::get('/peminjaman', [AdminPeminjaman::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/{id}/terima', [AdminPeminjaman::class, 'terima'])->name('peminjaman.terima');
    Route::post('/peminjaman/{id}/tolak', [AdminPeminjaman::class, 'tolak'])->name('peminjaman.tolak');
    Route::get('/peminjaman/riwayat', [AdminPeminjaman::class, 'riwayat'])->name('peminjaman.riwayat');

    // pengembalian
    Route::get('/pengembalian', [AdminPengembalian::class, 'index'])->name('pengembalian.index');
    Route::post('/pengembalian/{id}/konfirmasi', [AdminPengembalian::class, 'konfirmasi'])->name('pengembalian.konfirmasi');
     
    // ulasan 
    Route::get('/ulasan', [AdminUlasan::class, 'index'])->name('ulasan.index');
    Route::delete('/ulasan/{id}', [AdminUlasan::class, 'destroy'])->name('ulasan.destroy');

    // laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// =====================
// PETUGAS ROUTES
// =====================
Route::prefix('petugas')->name('petugas.')->middleware('auth.petugas')->group(function () {
    Route::get('/dashboard', [PetugasDashboard::class, 'index'])->name('dashboard');

    // peminjaman
    Route::get('/peminjaman', [PetugasPeminjaman::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/{id}/terima', [PetugasPeminjaman::class, 'terima'])->name('peminjaman.terima');
    Route::post('/peminjaman/{id}/tolak', [PetugasPeminjaman::class, 'tolak'])->name('peminjaman.tolak');
    // pengembalian
    Route::get('/pengembalian', [PetugasPengembalian::class, 'index'])->name('pengembalian.index');
    Route::post('/pengembalian/{id}/konfirmasi', [PetugasPengembalian::class, 'konfirmasi'])->name('pengembalian.konfirmasi');
});

// =====================
// USER ROUTES
// =====================
Route::prefix('user')->name('user.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');

    // Peminjaman
    Route::get('/pinjam/{bukuId}', [UserPeminjaman::class, 'create'])->name('peminjaman.create');
    Route::post('/pinjam', [UserPeminjaman::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/bukti/{id}', [UserPeminjaman::class, 'bukti'])->name('peminjaman.bukti');
    Route::get('/peminjaman/riwayat', [UserPeminjaman::class, 'riwayat'])->name('peminjaman.riwayat');

    // pengembalian
    Route::get('/pengembalian/riwayat', [UserPengembalian::class, 'riwayat'])->name('pengembalian.riwayat');
    Route::get('/pengembalian/{peminjamanId}', [UserPengembalian::class, 'create'])->name('pengembalian.create');
    Route::post('/pengembalian', [UserPengembalian::class, 'store'])->name('pengembalian.store');

    // ulasan 
    Route::get('/ulasan/{peminjamanId}', [UserUlasan::class, 'create'])->name('ulasan.create');
    Route::post('/ulasan', [UserUlasan::class, 'store'])->name('ulasan.store');
    
    // buku
    Route::get('/buku/{bukuId}', [UserDashboard::class, 'detail'])->name('buku.detail');

    // koleksi 
    Route::get('/koleksi', [UserKoleksi::class, 'index'])->name('koleksi.index');
     Route::post('/koleksi/{bukuId}', [UserKoleksi::class, 'store'])->name('koleksi.store');
    Route::delete('/koleksi/{bukuId}', [UserKoleksi::class, 'destroy'])->name('koleksi.destroy');
});
