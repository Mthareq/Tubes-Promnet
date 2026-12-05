<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\DosenDashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/laporan/export', [AdminDashboardController::class, 'export'])->name('admin.laporan.export');
    Route::post('/admin/validasi/{validasi}/sahkan', [AdminDashboardController::class, 'sahkan'])->name('admin.validasi.sahkan');
    Route::post('/admin/validasi/{validasi}/revisi', [AdminDashboardController::class, 'revisi'])->name('admin.validasi.revisi');

    Route::get('/dosen/dashboard', [DosenDashboardController::class, 'index'])->name('dosen.dashboard');
    Route::post('/dosen/validasi/{slug}/{aktivitas}/setujui', [DosenDashboardController::class, 'setujui'])->name('dosen.validasi.setujui');
    Route::post('/dosen/validasi/{slug}/{aktivitas}/revisi', [DosenDashboardController::class, 'revisi'])->name('dosen.validasi.revisi');
    Route::get('/mahasiswa/dashboard', [MahasiswaDashboardController::class, 'index'])->name('mahasiswa.dashboard');
    Route::post('/mahasiswa/aktivitas', [AktivitasController::class, 'store'])->name('mahasiswa.aktivitas.store');
});
