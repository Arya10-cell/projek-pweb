<?php

use App\Http\Controllers\AntreanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalDokterController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PersetujuanJadwalController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/login');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:dokter')->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/jadwal', [PersetujuanJadwalController::class, 'index'])->name('jadwal.index');
    Route::patch('/jadwal/{id}/setujui', [PersetujuanJadwalController::class, 'setujui'])
        ->name('jadwal.setujui')->whereNumber('id');
    Route::patch('/jadwal/{id}/tolak', [PersetujuanJadwalController::class, 'tolak'])
        ->name('jadwal.tolak')->whereNumber('id');
});

    // /dashboard -> dashboard sesuai role
    Route::get('/dashboard', fn () => redirect('/' . auth()->user()->role . '/dashboard'))
        ->name('dashboard.index');

    // Dashboard per role
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin')->name('admin.dashboard');

    Route::get('/dokter/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:dokter')->name('dokter.dashboard');

    Route::get('/pasien/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:pasien')->name('pasien.dashboard');

    
    Route::middleware('role:admin')->group(function () {

        // CRUD pasien (Arya)
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::patch('pasien/{id}/restore', [PasienController::class, 'restore'])->name('pasien.restore');
            Route::resource('pasien', PasienController::class)->except(['show']);
        });

        // Jadwal dokter (Wawa)
        Route::resource('jadwal-dokter', JadwalDokterController::class);

        // Poli (Ipit)
        Route::resource('poli', PoliController::class)
            ->except(['show'])
            ->parameters(['poli' => 'poli']);
    });

    
    Route::middleware('role:admin,dokter')->group(function () {

        // Laporan (Wawa)
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

        // Antrean (Ipit)
        Route::prefix('antrean')->name('antrean.')->controller(AntreanController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/terbitkan', 'create')->name('create');
            Route::post('/terbitkan', 'store')->name('store');
            Route::post('/panggil-berikutnya', 'panggilBerikutnya')->name('panggil-berikutnya');
            Route::get('/{id}', 'show')->name('show')->whereNumber('id');
            Route::patch('/{id}/panggil', 'panggil')->name('panggil')->whereNumber('id');
            Route::patch('/{id}/status', 'updateStatus')->name('status')->whereNumber('id');
        });
    });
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

