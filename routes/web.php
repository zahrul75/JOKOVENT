<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenyelenggaraController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\RoleMiddleware;

// Rute untuk Halaman Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Rute untuk Halaman Register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Rute Logout (membutuhkan autentikasi)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth:pengguna')->group(function () {
    Route::get('/pengguna/dashboard', [PesertaController::class, 'index'])->name('pengguna.dashboard');
    Route::get('/pengguna/cara-ikut', [PesertaController::class, 'caraIkut'])->name('pengguna.cara_ikut');
    Route::get('/pengguna/tentang-kami', [PesertaController::class, 'tentangKami'])->name('pengguna.tentang_kami');
    Route::get('/pengguna/kontak', [PesertaController::class, 'kontak'])->name('pengguna.kontak');
    Route::get('/lomba/kategori/{kategori}', [PesertaController::class, 'showLombaByKategori'])->name('pengguna.lomba.by_kategori');
});

Route::get('/pengguna/profile', [PesertaController::class, 'showProfileForm'])->name('pengguna.profile');
Route::post('/pengguna/profile/update', [PesertaController::class, 'updateProfile'])->name('pengguna.profile_update');
// Route::get('/riwayat-pendaftaran', [PenggunaController::class, 'riwayatPendaftaran'])->name('pengguna.riwayat_pendaftaran')->middleware('auth');
Route::middleware('auth:pengguna')->group(function () {
    Route::get('/pengguna/riwayat-pendaftaran', [App\Http\Controllers\PesertaController::class, 'riwayatPendaftaran'])->name('pengguna.riwayat_pendaftaran');
});

Route::middleware('auth:pengguna')->group(function () {
    
    // Rute untuk menampilkan form pendaftaran lomba
    Route::get('/pengguna/lomba/{id_lomba}/daftar', [PesertaController::class, 'showPendaftaranLombaForm'])->name('pengguna.pendaftaran_lomba.form');
    
    // Rute untuk submit form pendaftaran lomba
    Route::post('/pengguna/lomba/{id_lomba}/daftar', [PesertaController::class, 'submitPendaftaranLomba'])->name('pengguna.pendaftaran_lomba.submit');
});


    Route::middleware(['auth:pengguna', 'role:penyelenggara'])->prefix('penyelenggara')->name('penyelenggara.')->group(function () {
        Route::get('/dashboard', [PenyelenggaraController::class, 'index'])->name('dashboard');
        Route::get('/tentang-kami', [PenyelenggaraController::class, 'tentangKami'])->name('tentang_kami');
        Route::get('/kontak', [PenyelenggaraController::class, 'kontak'])->name('kontak');
        
        
        Route::get('/profile', [PenyelenggaraController::class, 'showProfileForm'])->name('profile'); 
        Route::post('/profile/update', [PenyelenggaraController::class, 'updateProfile'])->name('profile.update'); 
        Route::post('/profile/update', [PenyelenggaraController::class, 'updateProfile'])->name('profile.update');

        // Route::post('/profile/update', [PenyelenggaraController::class, 'updateProfile'])->name('profile.update');
        
        Route::get('/lomba/create', [PenyelenggaraController::class, 'createLombaForm'])->name('lomba.create');
        Route::post('/lomba/store', [PenyelenggaraController::class, 'storeLomba'])->name('lomba.store');

        Route::get('/lomba/kategori/{kategori}', [PenyelenggaraController::class, 'showLombaByKategori'])->name('lomba.by_kategori');
        
        Route::get('/riwayat-lomba', [PenyelenggaraController::class, 'riwayatLomba'])->name('riwayat_lomba');
        // Route::get('/lomba/{id_lomba}/detail', [PenyelenggaraController::class, 'showLombaDetail'])->name('lomba.show');
        // Route::get('/lomba/kategori/{kategori}', [PenyelenggaraController::class, 'showLombaByKategori'])->name('pengguna.lomba.by_kategori');
        Route::get('/lomba/kategori/{kategori}', [PenyelenggaraController::class, 'showLombaByKategori'])->name('lomba.by_kategori');
        Route::get('/lomba/{id_lomba}/detail', [PenyelenggaraController::class, 'showLombaDetail'])->name('lomba.show');
    });
    // Route::middleware(['auth:penyelenggara'])->prefix('penyelenggara')->name('penyelenggara.')->group(function () {
        //     Route::get('/dashboard', [PenyelenggaraController::class, 'index'])->name('dashboard'); 
        //     Route::get('/tentang-kami', [PenyelenggaraController::class, 'tentangKami'])->name('tentang_kami');
        //     Route::get('/kontak', [PenyelenggaraController::class, 'kontak'])->name('kontak');
        
        // });
        
        Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    
            // Dashboard
            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
            // Route untuk Manajemen Lomba
            Route::get('/lomba', [AdminController::class, 'daftarLomba'])->name('lomba.index');
            Route::post('/lomba/{id_lomba}/update-status', [AdminController::class, 'updateStatusLomba'])->name('lomba.update_status');
            Route::delete('/lomba/{id_lomba}/destroy', [AdminController::class, 'hapusLomba'])->name('lomba.destroy');
        
            // Route untuk Manajemen Pendaftaran
            Route::get('/pendaftaran', [AdminController::class, 'daftarPendaftaran'])->name('pendaftaran.index');
            Route::post('/pendaftaran/{id_pendaftaran}/update-status', [AdminController::class, 'updateStatusPendaftaran'])->name('pendaftaran.update_status');
            Route::delete('/pendaftaran/{id_pendaftaran}/destroy', [AdminController::class, 'hapusPendaftaran'])->name('pendaftaran.destroy');

            Route::get('/pengguna', [AdminController::class, 'daftarPengguna'])->name('pengguna.index');
            Route::delete('/pengguna/{id_pengguna}/destroy', [AdminController::class, 'hapusPengguna'])->name('pengguna.destroy');

            Route::get('/kategori', [AdminController::class, 'daftarKategori'])->name('kategori.index');
            Route::post('/kategori/{id_kategori}/update-gambar', [AdminController::class, 'updateGambarKategori'])->name('kategori.update_gambar');

            Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('kategori.store');
            Route::post('/kategori/{id_kategori}/update-gambar', [AdminController::class, 'updateGambarKategori'])->name('kategori.update_gambar');
        });
            // Route::get('/kategori/{kategori}', [PenggunaController::class, 'showLombaByCategory'])->name('lomba.by.kategori');
    