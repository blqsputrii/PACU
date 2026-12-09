<?php

use App\Http\Controllers\AturanPoinController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BandingController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeputusanBandingController;
use App\Http\Controllers\KlaimRewardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PenutupanPeriodeController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LeaderboardController::class, 'index'])->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/dashboard', [LeaderboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
});

Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('/progress/create', [ProgressController::class, 'create'])->name('progress.create');
    Route::post('/progress', [ProgressController::class, 'store'])->name('progress.store');
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/banding/ajukan/{id}', [BandingController::class, 'create'])->name('banding.create');
    Route::post('/banding/ajukan/{id}', [BandingController::class, 'store'])->name('banding.store');
    Route::get('/reward', [RewardController::class, 'index'])->name('reward.index');
    Route::post('/reward', [RewardController::class, 'store'])->name('reward.store');
});

Route::middleware(['auth', 'role:1'])->group(function () {
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{id}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi/{id}', [VerifikasiController::class, 'update'])->name('verifikasi.update');
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::patch('/pegawai/{id}/status', [PegawaiController::class, 'ubahStatus'])->name('pegawai.status');
    Route::resource('pegawai', PegawaiController::class)->except(['index', 'show']);
    Route::get('/laporan/rekap', [LaporanController::class, 'rekap'])->name('laporan.rekap');
    Route::resource('aturan-poin', AturanPoinController::class)
        ->except('show')
        ->parameters(['aturan-poin' => 'aturan_poin']);
    Route::get('/periode', [PenutupanPeriodeController::class, 'index'])->name('periode.index');
    Route::post('/periode', [PenutupanPeriodeController::class, 'store'])->name('periode.store');
    Route::get('/periode/{id}', [PenutupanPeriodeController::class, 'show'])->name('periode.show');
    Route::get('/banding', [KeputusanBandingController::class, 'index'])->name('banding.index');
    Route::get('/banding/{id}', [KeputusanBandingController::class, 'show'])->name('banding.show');
    Route::post('/banding/{id}', [KeputusanBandingController::class, 'update'])->name('banding.update');
    Route::resource('kategori', KategoriController::class)->except(['index', 'show']);
    Route::get('/klaim-reward', [KlaimRewardController::class, 'index'])->name('klaim.index');
    Route::post('/klaim-reward/{id}', [KlaimRewardController::class, 'update'])->name('klaim.update');
});
