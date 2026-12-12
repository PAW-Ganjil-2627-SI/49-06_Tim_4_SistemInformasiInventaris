<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\VehicleAssetController;
use App\Http\Controllers\VendorController;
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

    // CRUD Katalog Barang
    Route::resource('barang', BarangController::class)->except(['show']);

    // CRUD Vendor / Supplier
    Route::resource('vendor', VendorController::class)->except(['show']);

    // CRUD Armada Operasional (Vehicle Asset)
    Route::get('/kendaraan', [VehicleAssetController::class, 'daftarKendaraan'])
        ->name('vehicle_asset.daftar_kendaraan');
    Route::get('/kendaraan/create', [VehicleAssetController::class, 'tambahBaru'])
        ->name('vehicle_asset.tambahBaru');
    Route::post('/kendaraan', [VehicleAssetController::class, 'simpanBaru'])
        ->name('vehicle_asset.simpanBaru');
    Route::get('/kendaraan/{vehicle_asset}/edit', [VehicleAssetController::class, 'editKendaraan'])
        ->name('vehicle_asset.editKendaraan');
    Route::put('/kendaraan/{vehicle_asset}', [VehicleAssetController::class, 'update'])
        ->name('vehicle_asset.update');
    Route::delete('/kendaraan/{vehicle_asset}', [VehicleAssetController::class, 'destroy'])
        ->name('vehicle_asset.hapusKendaraan');
});

require __DIR__.'/auth.php';