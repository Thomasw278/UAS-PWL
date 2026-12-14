<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Admin : kelola data peralatan dan menghapus transaksi
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/peralatan/create', [PeralatanController::class, 'create'])->name('peralatan.create');
    Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.store');
    Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])->name('peralatan.edit');
    Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])->name('peralatan.update');
    Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])->name('peralatan.destroy');
    Route::delete('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'destroy'])->name('transaksi.destroy');
});

// Admin & Anggota : Lihat peralatan, cetak PDF, kelola transaksi peminjaman
Route::middleware(['auth', 'role:admin,anggota'])->group(function () {
    Route::get('/peralatan', [PeralatanController::class, 'index'])->name('peralatan.index');
    Route::get('/transaksi/pdf', [TransaksiPeminjamanController::class, 'pdf'])->name('transaksi.pdf');
    Route::get('/transaksi', [TransaksiPeminjamanController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [TransaksiPeminjamanController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiPeminjamanController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}/edit', [TransaksiPeminjamanController::class, 'edit'])->name('transaksi.edit');
    Route::put('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'update'])->name('transaksi.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
