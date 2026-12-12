<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VehicleAssetController;
use App\Http\Controllers\BarangController;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    // Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // CRUD Vendor
    Route::resource('vendor', VendorController::class)
        ->except(['show']);

    // CRUD Barang
    Route::resource('barang', BarangController::class)
        ->except(['show']);

    // CRUD Armada Operasional
    Route::resource('kendaraan', VehicleAssetController::class);
});

//Halaman setelah login
Route::middleware('auth')->group(function () {
    Route::get('/barang', function () {
        return view('dashboard');
    })->name('barang');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});