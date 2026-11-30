<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalDokterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;

Route::get('/', fn () => redirect('/login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::patch('pasien/{id}/restore', [PasienController::class, 'restore'])->name('pasien.restore');
    Route::resource('pasien', PasienController::class)->except(['show']);
});
Route::resource('jadwal-dokter', JadwalDokterController::class);

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('role:admin')->name('admin.dashboard');

    Route::get('/dokter/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:dokter')->name('dokter.dashboard');

    Route::get('/pasien/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:pasien')->name('pasien.dashboard');
});

Route::get('/dashboard', fn () => redirect('/' . auth()->user()->role . '/dashboard'))
    ->middleware('auth')
    ->name('dashboard.index');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
});