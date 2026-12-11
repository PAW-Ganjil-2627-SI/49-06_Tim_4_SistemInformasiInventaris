<?php

<<<<<<< HEAD
<<<<<<< HEAD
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
=======
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RakController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Rute Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Hak akses Lihat, Tambah, Ubah untuk Admin & Staff (kecuali destroy)
    Route::resource('rak', RakController::class)->except(['destroy']);

    // Hak akses Hapus KHUSUS ADMIN
    Route::delete('/rak/{rak}', [RakController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('rak.destroy');
});

require __DIR__.'/auth.php';
<<<<<<< HEAD
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
