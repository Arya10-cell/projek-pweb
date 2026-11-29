<?php

use App\Http\Controllers\DokterController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== Dinar: Kelola Data Dokter (admin) =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('dokter', DokterController::class)->except(['show']);
});

// ===== Dinar: Daftar Berobat, Batalkan Daftar, Riwayat Kunjungan (pasien) =====
Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->name('pasien.')->group(function () {
    Route::get('/daftar-berobat', [PendaftaranController::class, 'create'])->name('daftar.create');
    Route::post('/daftar-berobat', [PendaftaranController::class, 'store'])->name('daftar.store');
    Route::patch('/pendaftaran/{pendaftaran}/batal', [PendaftaranController::class, 'batal'])->name('daftar.batal');
    Route::get('/riwayat', [PendaftaranController::class, 'riwayat'])->name('riwayat');
});

