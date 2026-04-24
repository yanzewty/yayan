<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IzinController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Middleware AUTH (Sudah Login)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [IzinController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [IzinController::class, 'index'])->name('admin.dashboard');

    // Proses Izin (Ditambah throttle:6,1 artinya max 6 kali klik per menit biar gak spam klik simpan)
    Route::post('/izin/store', [IzinController::class, 'store'])->middleware('throttle:6,1')->name('izin.store');
    
    // Fitur Cancel
    Route::post('/izin/cancel/{id}', [IzinController::class, 'cancel'])->name('izin.cancel');
    
    // Route Approve & Reject
    Route::post('/izin/approve/{id}', [IzinController::class, 'approve'])->name('izin.approve');
    Route::post('/izin/reject/{id}', [IzinController::class, 'reject'])->name('izin.reject');
    
    // Cetak QR Code
    Route::get('/izin/print/{id}', [IzinController::class, 'print'])->name('izin.print');

    // Route Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- BAGIAN PENTING UNTUK KEAMANAN REGISTRASI ---
// Kita "menimpa" route POST register dari auth.php agar menggunakan Rate Limiter 'registrasi' 
// yang tadi kita buat di AppServiceProvider.
Route::post('register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'store'])
    ->middleware(['guest', 'throttle:registrasi']); 

require __DIR__.'/auth.php';