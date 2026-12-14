<?php

use App\Http\Controllers\BidController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/contracts', [ProcurementController::class, 'contracts'])->name('contracts.index');

    // Rute Umum (Semua Role yang Login bisa lihat daftar & detail tender)
    Route::get('/procurements', [ProcurementController::class, 'index'])->name('procurements.index');
    Route::get('/procurements/{procurement}', [ProcurementController::class, 'show'])->name('procurements.show');

    // Khusus Admin: Verifikasi Vendor
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/vendors', [VendorController::class, 'index'])->name('admin.vendors.index');
        Route::patch('/admin/vendors/{vendor}/verify', [VendorController::class, 'verify'])->name('admin.vendors.verify');
        Route::patch('/admin/vendors/{vendor}/reject', [VendorController::class, 'reject'])->name('admin.vendors.reject');
    });

    // Khusus Buyer: Buat Paket Pengadaan & Tetapkan Pemenang Tender
    Route::middleware('role:buyer')->group(function () {
        Route::get('/procurements-create', [ProcurementController::class, 'create'])->name('procurements.create');
        Route::post('/procurements', [ProcurementController::class, 'store'])->name('procurements.store');
        Route::patch('/bids/{bid}/accept', [BidController::class, 'accept'])->name('bids.accept');
    });

    // Khusus Vendor: Ajukan Penawaran Harga (Bid)
    Route::middleware('role:vendor')->group(function () {
        Route::post('/procurements/{procurement}/bids', [BidController::class, 'store'])->name('bids.store');
    });
});

require __DIR__.'/auth.php';