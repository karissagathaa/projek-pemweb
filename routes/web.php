<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WishController;

// 1. Halaman yang bisa diakses SIAPAPUN (Tanpa Login)
Route::get('/', [WishController::class, 'landing']);
Route::get('/test-login', function () {
    return view('auth.login');
});

// Rute simpan harus di luar agar Tamu di Homepage bisa mengisi tanpa login
Route::post('/store-wish', [WishController::class, 'store']);


// 2. Halaman yang WAJIB LOGIN (Hanya untuk Admin)
Route::middleware('auth')->group(function () {
    
    // Halaman Dashboard Admin
    Route::get('/dashboard-admin', [WishController::class, 'dashboard'])->name('dashboard');

    // Profile Routes (Bawaan Laravel)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur Kelola (CRUD) yang hanya boleh diakses Admin
    Route::get('/manage-wishes', [WishController::class, 'index']);
    Route::delete('/delete-wish/{id}', [WishController::class, 'destroy']);
    Route::get('/edit-wish/{id}', [WishController::class, 'edit']);
    Route::put('/update-wish/{id}', [WishController::class, 'update']);

});

require __DIR__.'/auth.php';