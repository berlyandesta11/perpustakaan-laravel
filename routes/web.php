<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('katalog'));

Route::get('/dashboard', fn () => redirect()->route('katalog'))
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Anggota
    Route::get('/katalog', [BookController::class, 'katalog'])->name('katalog');
    Route::post('/pinjam/{book}', [LoanController::class, 'store'])->name('pinjam');
    Route::get('/riwayat', [LoanController::class, 'riwayat'])->name('riwayat');

    // Admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('books', BookController::class)->except('show');
        Route::get('loans', [LoanController::class, 'admin'])->name('loans');
        Route::patch('loans/{loan}/kembali', [LoanController::class, 'kembali'])->name('loans.kembali');
    });

    // Profil (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';