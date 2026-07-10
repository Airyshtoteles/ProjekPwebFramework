<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PedagangController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [PublicController::class, 'landing'])->name('landing');
Route::get('/catalog', [PublicController::class, 'catalog'])->name('catalog');
Route::get('/merchant/{id}', [PublicController::class, 'merchantDetail'])->name('merchant_detail');
Route::get('/slot-map', [PublicController::class, 'slotMap'])->name('slot_map');
Route::get('/about', [PublicController::class, 'about'])->name('about');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerProcess'])->name('register.process');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/change-password', [AuthController::class, 'changePassword'])->name('change_password');
    Route::post('/change-password', [AuthController::class, 'changePasswordProcess'])->name('change_password.process');

    // Admin Group
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Pedagang Management
        Route::get('/pedagang', [AdminController::class, 'pedagangIndex'])->name('pedagang.index');
        Route::get('/pedagang/create', [AdminController::class, 'pedagangCreate'])->name('pedagang.create');
        Route::post('/pedagang', [AdminController::class, 'pedagangStore'])->name('pedagang.store');
        Route::get('/pedagang/{id}', [AdminController::class, 'pedagangShow'])->name('pedagang.show');
        Route::get('/pedagang/{id}/edit', [AdminController::class, 'pedagangEdit'])->name('pedagang.edit');
        Route::post('/pedagang/{id}/update', [AdminController::class, 'pedagangUpdate'])->name('pedagang.update');
        Route::post('/pedagang/{id}/delete', [AdminController::class, 'pedagangDelete'])->name('pedagang.delete');
        Route::post('/pedagang/{id}/approve', [AdminController::class, 'pedagangApprove'])->name('pedagang.approve');

        // Slot Lapak Management
        Route::get('/slot', [AdminController::class, 'slotIndex'])->name('slot.index');
        Route::get('/slot/create', [AdminController::class, 'slotCreate'])->name('slot.create');
        Route::post('/slot', [AdminController::class, 'slotStore'])->name('slot.store');
        Route::get('/slot/{id}/edit', [AdminController::class, 'slotEdit'])->name('slot.edit');
        Route::post('/slot/{id}/update', [AdminController::class, 'slotUpdate'])->name('slot.update');
        Route::post('/slot/{id}/delete', [AdminController::class, 'slotDelete'])->name('slot.delete');
        Route::get('/slot/{id}/assign', [AdminController::class, 'slotAssign'])->name('slot.assign');
        Route::post('/slot/{id}/assign', [AdminController::class, 'slotAssignProcess'])->name('slot.assign.process');

        // Kategori Management
        Route::get('/kategori', [AdminController::class, 'kategoriIndex'])->name('kategori.index');
        Route::get('/kategori/create', [AdminController::class, 'kategoriCreate'])->name('kategori.create');
        Route::post('/kategori', [AdminController::class, 'kategoriStore'])->name('kategori.store');
        Route::get('/kategori/{id}/edit', [AdminController::class, 'kategoriEdit'])->name('kategori.edit');
        Route::post('/kategori/{id}/update', [AdminController::class, 'kategoriUpdate'])->name('kategori.update');
        Route::post('/kategori/{id}/delete', [AdminController::class, 'kategoriDelete'])->name('kategori.delete');

        // User Management
        Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'usersCreate'])->name('users.create');
        Route::post('/users', [AdminController::class, 'usersStore'])->name('users.store');
        Route::get('/users/{id}/edit', [AdminController::class, 'usersEdit'])->name('users.edit');
        Route::post('/users/{id}/update', [AdminController::class, 'usersUpdate'])->name('users.update');
        Route::post('/users/{id}/delete', [AdminController::class, 'usersDelete'])->name('users.delete');

        // Pembayaran Management
        Route::get('/pembayaran', [AdminController::class, 'pembayaranIndex'])->name('pembayaran.index');
        Route::get('/pembayaran/create', [AdminController::class, 'pembayaranCreate'])->name('pembayaran.create');
        Route::post('/pembayaran', [AdminController::class, 'pembayaranStore'])->name('pembayaran.store');
        Route::get('/pembayaran/{id}', [AdminController::class, 'pembayaranShow'])->name('pembayaran.show');
        Route::post('/pembayaran/{id}/verify', [AdminController::class, 'pembayaranVerify'])->name('pembayaran.verify');
        Route::post('/pembayaran/{id}/reject', [AdminController::class, 'pembayaranReject'])->name('pembayaran.reject');
        Route::post('/pembayaran/{id}/delete', [AdminController::class, 'pembayaranDelete'])->name('pembayaran.delete');

        // Reports
        Route::get('/laporan/pedagang', [AdminController::class, 'laporanPedagang'])->name('laporan.pedagang');
        Route::get('/laporan/slot', [AdminController::class, 'laporanSlot'])->name('laporan.slot');
        Route::get('/laporan/pembayaran', [AdminController::class, 'laporanPembayaran'])->name('laporan.pembayaran');
        Route::get('/laporan/pendapatan', [AdminController::class, 'laporanPendapatan'])->name('laporan.pendapatan');
        Route::post('/laporan/export', [AdminController::class, 'laporanExport'])->name('laporan.export');

        // Announcements
        Route::get('/pengumuman', [AdminController::class, 'pengumumanIndex'])->name('pengumuman.index');
        Route::get('/pengumuman/create', [AdminController::class, 'pengumumanCreate'])->name('pengumuman.create');
        Route::post('/pengumuman', [AdminController::class, 'pengumumanStore'])->name('pengumuman.store');
        Route::get('/pengumuman/{id}/edit', [AdminController::class, 'pengumumanEdit'])->name('pengumuman.edit');
        Route::post('/pengumuman/{id}/update', [AdminController::class, 'pengumumanUpdate'])->name('pengumuman.update');
        Route::post('/pengumuman/{id}/delete', [AdminController::class, 'pengumumanDelete'])->name('pengumuman.delete');

        // Settings
        Route::get('/pengaturan', [AdminController::class, 'pengaturanIndex'])->name('pengaturan.index');
        Route::post('/pengaturan', [AdminController::class, 'pengaturanUpdate'])->name('pengaturan.update');

        // Logs
        Route::get('/log', [AdminController::class, 'logIndex'])->name('log.index');
    });

    // Petugas Group
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');

        // Pedagang Management
        Route::get('/pedagang', [PetugasController::class, 'pedagangIndex'])->name('pedagang.index');
        Route::get('/pedagang/{id}', [PetugasController::class, 'pedagangShow'])->name('pedagang.show');
        Route::post('/pedagang/{id}/approve', [PetugasController::class, 'pedagangApprove'])->name('pedagang.approve');

        // Slot lapak assignment
        Route::get('/slot', [PetugasController::class, 'slotIndex'])->name('slot.index');
        Route::get('/slot/{id}/assign', [PetugasController::class, 'slotAssignForm'])->name('slot.assign.form');
        Route::post('/slot/{id}/assign', [PetugasController::class, 'slotAssign'])->name('slot.assign');

        // Pembayaran verification and record
        Route::get('/pembayaran', [PetugasController::class, 'pembayaranIndex'])->name('pembayaran.index');
        Route::get('/pembayaran/create', [PetugasController::class, 'pembayaranCreate'])->name('pembayaran.create');
        Route::post('/pembayaran', [PetugasController::class, 'pembayaranStore'])->name('pembayaran.store');
        Route::get('/pembayaran/{id}', [PetugasController::class, 'pembayaranShow'])->name('pembayaran.show');
        Route::post('/pembayaran/{id}/verify', [PetugasController::class, 'pembayaranVerify'])->name('pembayaran.verify');
        Route::post('/pembayaran/{id}/reject', [PetugasController::class, 'pembayaranReject'])->name('pembayaran.reject');

        // Laporan
        Route::get('/laporan', [PetugasController::class, 'laporanIndex'])->name('laporan.index');
        Route::post('/laporan/export', [PetugasController::class, 'laporanExport'])->name('laporan.export');
    });

    // Pedagang Group
    Route::middleware('role:pedagang')->prefix('pedagang')->name('pedagang.')->group(function () {
        Route::get('/dashboard', [PedagangController::class, 'dashboard'])->name('dashboard');

        // Profile
        Route::get('/profil', [PedagangController::class, 'profilIndex'])->name('profil.index');
        Route::post('/profil', [PedagangController::class, 'profilUpdate'])->name('profil.update');

        // Gallery
        Route::get('/galeri', [PedagangController::class, 'galeriIndex'])->name('galeri.index');
        Route::post('/galeri', [PedagangController::class, 'galeriStore'])->name('galeri.store');
        Route::post('/galeri/{id}/delete', [PedagangController::class, 'galeriDelete'])->name('galeri.delete');

        // Slot Saya
        Route::get('/slot', [PedagangController::class, 'slotIndex'])->name('slot.index');

        // Payments
        Route::get('/pembayaran', [PedagangController::class, 'pembayaranIndex'])->name('pembayaran.index');
        Route::get('/pembayaran/bayar', [PedagangController::class, 'pembayaranBayar'])->name('pembayaran.bayar');
        Route::post('/pembayaran/bayar', [PedagangController::class, 'pembayaranStore'])->name('pembayaran.store');
        Route::get('/pembayaran/{id}', [PedagangController::class, 'pembayaranShow'])->name('pembayaran.show');
    });
});
