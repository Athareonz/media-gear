<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

// Halaman utama publik
Route::get('/', function () {
    return view('home');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman setelah login
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Katalog: Admin dan Peminjam dapat melihat daftar
    Route::get('/katalog', [EquipmentController::class, 'index'])
        ->name('equipment.index');

    // Pengelolaan katalog & master data: Admin saja
    Route::middleware('role:admin')->group(function () {
        Route::get('/katalog/create', [EquipmentController::class, 'create'])
            ->name('equipment.create');

        Route::post('/katalog', [EquipmentController::class, 'store'])
            ->name('equipment.store');

        Route::get('/katalog/{katalog}/edit', [EquipmentController::class, 'edit'])
            ->name('equipment.edit');

        Route::put('/katalog/{katalog}', [EquipmentController::class, 'update'])
            ->name('equipment.update');

        Route::delete('/katalog/{katalog}', [EquipmentController::class, 'destroy'])
            ->name('equipment.destroy');

        // Manajemen akun Peminjam: Admin saja
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        // Kategori: Admin saja
        Route::get('/kategori', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/kategori', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/kategori/{category}/edit', [CategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/kategori/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

        // Persetujuan peminjaman: Admin saja
        Route::patch('/peminjaman/{loan}/status', [LoanController::class, 'updateStatus'])
            ->name('loans.updateStatus');
    });

    // Detail katalog (ditempatkan setelah /katalog/create agar tidak tertimpa)
    Route::get('/katalog/{katalog}', [EquipmentController::class, 'show'])
        ->name('equipment.show');

    // Peminjaman: Admin dan Peminjam
    Route::get('/peminjaman', [LoanController::class, 'index'])
        ->name('loans.index');

    Route::post('/peminjaman', [LoanController::class, 'store'])
        ->name('loans.store');

    // Edit dan hapus pengajuan: Peminjam saja
    Route::middleware('role:peminjam')->group(function () {

        Route::get('/peminjaman/{loan}/edit', [LoanController::class, 'edit'])
            ->name('loans.edit');

        Route::put('/peminjaman/{loan}', [LoanController::class, 'update'])
            ->name('loans.update');

        Route::delete('/peminjaman/{loan}', [LoanController::class, 'destroy'])
            ->name('loans.destroy');

    });

});