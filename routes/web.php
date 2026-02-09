<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Welcome page (accessible without login)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');

// Protected routes - memerlukan autentikasi
Route::middleware('auth')->group(function () {
    Route::get('/home', [DashboardController::class, 'userDashboard'])->name('home');

    Route::resource('buku', BukuController::class);
    Route::resource('pinjaman', PinjamanController::class);

    // route untuk pengembalian buku
    Route::post('pinjaman/{id}/kembalikan', [PinjamanController::class, 'kembalikan'])->name('pinjaman.kembalikan');

    // halaman pengembalian (daftar yang dipinjam)
    Route::get('pengembalian', [PinjamanController::class, 'pengembalian'])->name('pengembalian.index');
});
