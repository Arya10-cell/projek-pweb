<?php

use App\Http\Controllers\AntreanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\DokterPasienController;
use App\Http\Controllers\JadwalDokterController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PersetujuanJadwalController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AdminPendaftaranController;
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

    // ===== PROFIL (semua role) =====
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // /dashboard -> dashboard sesuai role
    Route::get('/dashboard', function () {
        return match (strtolower(trim(auth()->user()->role))) {
            'admin'  => redirect()->route('admin.dashboard'),
            'dokter' => redirect()->route('dokter.dashboard'),
            'pasien' => redirect()->route('pasien.dashboard'),
            default  => abort(403),
        };
    })->name('dashboard.index');

    // ===== ADMIN =====
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('dokter', DokterController::class)->except(['show']);
            Route::patch('pasien/{id}/restore', [PasienController::class, 'restore'])->name('pasien.restore');
            Route::resource('pasien', PasienController::class)->except(['show']);   // Arya
        });

        Route::resource('jadwal-dokter', JadwalDokterController::class)->except(['show']);
        Route::get('admin/pendaftaran/create', [AdminPendaftaranController::class, 'create'])->name('admin.pendaftaran.create');
        Route::post('admin/pendaftaran', [AdminPendaftaranController::class, 'store'])->name('admin.pendaftaran.store');
        Route::resource('poli', PoliController::class)
            ->except(['show'])
            ->parameters(['poli' => 'poli']);
    });

    // ===== DOKTER =====
    Route::middleware('role:dokter')->group(function () {
        Route::get('/dokter/dashboard', [DashboardController::class, 'index'])->name('dokter.dashboard');

        Route::prefix('dokter')->name('dokter.')->group(function () {
            Route::get('/jadwal', [PersetujuanJadwalController::class, 'index'])->name('jadwal.index');
            Route::patch('/jadwal/{id}/setujui', [PersetujuanJadwalController::class, 'setujui'])
                ->name('jadwal.setujui')->whereNumber('id');
            Route::patch('/jadwal/{id}/tolak', [PersetujuanJadwalController::class, 'tolak'])
                ->name('jadwal.tolak')->whereNumber('id');
            Route::get('/pasien', [DokterPasienController::class, 'index'])->name('pasien.index');
        });
    });

    // ===== PASIEN =====
    Route::middleware('role:pasien')->group(function () {
        Route::get('/pasien/dashboard', [DashboardController::class, 'index'])->name('pasien.dashboard');

        Route::prefix('pasien')->name('pasien.')->group(function () {
            Route::get('/daftar-berobat', [PendaftaranController::class, 'create'])->name('daftar.create');
            Route::post('/daftar-berobat', [PendaftaranController::class, 'store'])->name('daftar.store');
            Route::patch('/pendaftaran/{pendaftaran}/batal', [PendaftaranController::class, 'batal'])->name('daftar.batal');
            Route::get('/riwayat', [PendaftaranController::class, 'riwayat'])->name('riwayat');
        });
    });

    // ===== ADMIN + DOKTER =====
    Route::middleware('role:admin,dokter')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    });

    // ===== ANTREAN (khusus ADMIN) =====
    Route::middleware('role:admin')->group(function () {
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
