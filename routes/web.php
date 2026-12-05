<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LeaderboardController::class, 'index'])->name('beranda');

Route::middleware('guest')->group(function () {
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store'); });

Route::middleware(['auth', 'role'])->group(function () {
Route::get('/dashboard', [LeaderboardController::class, 'index'])->name('dashboard');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); });

Route::middleware(['auth', 'role:2'])->group(function () {
Route::get('/progress/create', [ProgressController::class, 'create'])->name('progress.create');
Route::post('/progress', [ProgressController::class, 'store'])->name('progress.store');
Route::get('/history', [HistoryController::class, 'index'])->name('history.index'); });

Route::middleware(['auth', 'role:1'])->group(function () {
Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
Route::get('/verifikasi/{id}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
Route::post('/verifikasi/{id}', [VerifikasiController::class, 'update'])->name('verifikasi.update');

Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
Route::patch('/pegawai/{id}/status', [PegawaiController::class, 'ubahStatus'])->name('pegawai.status'); });
