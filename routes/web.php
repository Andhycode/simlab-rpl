<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminPeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('role:laboran')->group(function () {
        Route::resource('barang', BarangController::class);

        Route::get('/admin/peminjaman', [AdminPeminjamanController::class, 'index'])
            ->name('admin.peminjaman.index');

        Route::patch('/admin/peminjaman/{id}/approve', [AdminPeminjamanController::class, 'approve'])
            ->name('admin.peminjaman.approve');

        Route::patch('/admin/peminjaman/{id}/reject', [AdminPeminjamanController::class, 'reject'])
            ->name('admin.peminjaman.reject');

        Route::patch('/admin/peminjaman/{id}/return', [AdminPeminjamanController::class, 'returnItem'])
            ->name('admin.peminjaman.return');
    });

    Route::middleware('role:siswa')->group(function () {
        Route::get('/katalog', [KatalogController::class, 'index'])
            ->name('katalog.index');

        Route::post('/peminjaman', [PeminjamanController::class, 'store'])
            ->name('peminjaman.store');

        Route::get('/riwayat-pinjam', [PeminjamanController::class, 'riwayat'])
            ->name('riwayat-pinjam');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
