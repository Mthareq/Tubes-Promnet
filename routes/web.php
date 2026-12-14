<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\DirektoriTalentaController;
use App\Http\Controllers\DosenDashboardController;
use App\Http\Controllers\LaporanProdiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LombaController;
use App\Http\Controllers\MahasiswaDashboardController;
use App\Http\Controllers\ManajemenPenggunaController;
use App\Http\Controllers\MasterDosenController;
use App\Http\Controllers\MasterMahasiswaController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\ProfilDosenController;
use App\Http\Controllers\ProfilMahasiswaController;
use App\Http\Controllers\ProfilPublikController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\RiwayatValidasiController;
use App\Http\Controllers\StatistikProdiController;
use App\Http\Controllers\StatusValidasiController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\ValidasiPoinController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenValidasiPoin;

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

Route::get('/direktori-talenta', [DirektoriTalentaController::class, 'index'])->name('publik.beranda');
Route::get('/statistik-capaian-prodi', [StatistikProdiController::class, 'index'])->name('publik.statistik');
Route::get('/tentang-sipkpm', [TentangController::class, 'index'])->name('publik.tentang');
Route::get('/publik/profil-mahasiswa', [ProfilPublikController::class, 'show'])->name('publik.profil-mahasiswa');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/laporan/export', [AdminDashboardController::class, 'export'])->name('admin.laporan.export');
    Route::post('/admin/validasi/{validasi}/sahkan', [AdminDashboardController::class, 'sahkan'])->name('admin.validasi.sahkan');
    Route::post('/admin/validasi/{validasi}/revisi', [AdminDashboardController::class, 'revisi'])->name('admin.validasi.revisi');

    Route::get('/admin/data-master-mahasiswa', [MasterMahasiswaController::class, 'index'])->name('admin.mahasiswa');
    Route::get('/admin/data-master-mahasiswa/create', [MasterMahasiswaController::class, 'create'])->name('admin.mahasiswa.create');
    Route::post('/admin/data-master-mahasiswa', [MasterMahasiswaController::class, 'store'])->name('admin.mahasiswa.store');
    Route::get('/admin/data-master-mahasiswa/export', [MasterMahasiswaController::class, 'export'])->name('admin.mahasiswa.export');
    Route::post('/admin/data-master-mahasiswa/import', [MasterMahasiswaController::class, 'import'])->name('admin.mahasiswa.import');
    Route::get('/admin/data-master-mahasiswa/{mahasiswa}/edit', [MasterMahasiswaController::class, 'edit'])->name('admin.mahasiswa.edit');
    Route::put('/admin/data-master-mahasiswa/{mahasiswa}', [MasterMahasiswaController::class, 'update'])->name('admin.mahasiswa.update');
    Route::delete('/admin/data-master-mahasiswa/{mahasiswa}', [MasterMahasiswaController::class, 'destroy'])->name('admin.mahasiswa.destroy');

    Route::get('/admin/data-master-dosen', [MasterDosenController::class, 'index'])->name('admin.dosen');
    Route::get('/admin/data-master-dosen/create', [MasterDosenController::class, 'create'])->name('admin.dosen.create');
    Route::post('/admin/data-master-dosen', [MasterDosenController::class, 'store'])->name('admin.dosen.store');
    Route::get('/admin/data-master-dosen/export', [MasterDosenController::class, 'export'])->name('admin.dosen.export');
    Route::post('/admin/data-master-dosen/import', [MasterDosenController::class, 'import'])->name('admin.dosen.import');
    Route::get('/admin/data-master-dosen/{dosen}/edit', [MasterDosenController::class, 'edit'])->name('admin.dosen.edit');
    Route::put('/admin/data-master-dosen/{dosen}', [MasterDosenController::class, 'update'])->name('admin.dosen.update');
    Route::delete('/admin/data-master-dosen/{dosen}', [MasterDosenController::class, 'destroy'])->name('admin.dosen.destroy');

    Route::get('/admin/validasi-poin', [ValidasiPoinController::class, 'index'])->name('admin.validasi');
    Route::get('/admin/validasi-poin/export', [ValidasiPoinController::class, 'export'])->name('admin.validasi-poin.export');
    Route::post('/admin/validasi-poin/{validasi}/sahkan', [ValidasiPoinController::class, 'sahkan'])->name('admin.validasi-poin.sahkan');
    Route::post('/admin/validasi-poin/{validasi}/revisi', [ValidasiPoinController::class, 'revisi'])->name('admin.validasi-poin.revisi');

    Route::get('/admin/manajemen-pengguna', [ManajemenPenggunaController::class, 'index'])->name('admin.pengguna');
    Route::get('/admin/manajemen-pengguna/create', [ManajemenPenggunaController::class, 'create'])->name('admin.pengguna.create');
    Route::post('/admin/manajemen-pengguna', [ManajemenPenggunaController::class, 'store'])->name('admin.pengguna.store');
    Route::post('/admin/manajemen-pengguna/import', [ManajemenPenggunaController::class, 'import'])->name('admin.pengguna.import');
    Route::get('/admin/manajemen-pengguna/{pengguna}/edit', [ManajemenPenggunaController::class, 'edit'])->name('admin.pengguna.edit');
    Route::put('/admin/manajemen-pengguna/{pengguna}', [ManajemenPenggunaController::class, 'update'])->name('admin.pengguna.update');
    Route::post('/admin/manajemen-pengguna/{pengguna}/reset-password', [ManajemenPenggunaController::class, 'resetPassword'])->name('admin.pengguna.reset-password');
    Route::post('/admin/manajemen-pengguna/{pengguna}/toggle-status', [ManajemenPenggunaController::class, 'toggleStatus'])->name('admin.pengguna.toggle-status');
    Route::delete('/admin/manajemen-pengguna/{pengguna}', [ManajemenPenggunaController::class, 'destroy'])->name('admin.pengguna.destroy');

    Route::get('/admin/rekap-laporan', [LaporanProdiController::class, 'index'])->name('admin.laporan');
    Route::get('/admin/rekap-laporan/create', [LaporanProdiController::class, 'create'])->name('admin.laporan.create');
    Route::get('/admin/rekap-laporan/edit', [LaporanProdiController::class, 'edit'])->name('admin.laporan.edit');
    Route::get('/admin/rekap-laporan/export', [LaporanProdiController::class, 'export'])->name('admin.rekap-laporan.export');

    Route::get('/dosen/dashboard', [DosenDashboardController::class, 'index'])->name('dosen.dashboard');
    Route::post('/dosen/validasi/{slug}/{aktivitas}/setujui', [DosenDashboardController::class, 'setujui'])->name('dosen.validasi.setujui');
    Route::post('/dosen/validasi/{slug}/{aktivitas}/revisi', [DosenDashboardController::class, 'revisi'])->name('dosen.validasi.revisi');
    Route::get('/dosen/riwayat', [RiwayatValidasiController::class, 'index'])->name('dosen.riwayat');
    Route::get('/dosen/riwayat/export', [RiwayatValidasiController::class, 'export'])->name('dosen.riwayat.export');
    Route::get('/dosen/profil', [ProfilDosenController::class, 'index'])->name('dosen.profil');
    Route::put('/dosen/profil', [ProfilDosenController::class, 'update'])->name('dosen.profil.update');
    Route::get('/dosen/validasi-poin', [DosenValidasiPoin::class, 'index'])->name('dosen.validasi-poin');
Route::get('/dosen/validasi-poin/export', [DosenValidasiPoin::class, 'export'])->name('dosen.validasi-poin.export');
Route::post('/dosen/validasi-poin/{validasi}/sahkan', [DosenValidasiPoin::class, 'sahkan'])->name('dosen.validasi-poin.sahkan');
Route::post('/dosen/validasi-poin/{validasi}/revisi', [DosenValidasiPoin::class, 'revisi'])->name('dosen.validasi-poin.revisi');

    Route::get('/mahasiswa/dashboard', [MahasiswaDashboardController::class, 'index'])->name('mahasiswa.dashboard');
    Route::get('/mahasiswa/ekspor-cv', [MahasiswaDashboardController::class, 'eksporCv'])->name('mahasiswa.ekspor-cv');
    Route::get('/mahasiswa/profil', [ProfilMahasiswaController::class, 'index'])->name('mahasiswa.profil');
    Route::put('/mahasiswa/profil', [ProfilMahasiswaController::class, 'update'])->name('mahasiswa.profil.update');
    Route::get('/mahasiswa/proyek', [ProyekController::class, 'index'])->name('mahasiswa.proyek');
    Route::get('/mahasiswa/proyek/create', [ProyekController::class, 'create'])->name('mahasiswa.proyek.create');
    Route::post('/mahasiswa/proyek', [ProyekController::class, 'store'])->name('mahasiswa.proyek.store');
    Route::get('/mahasiswa/proyek/{proyek}/edit', [ProyekController::class, 'edit'])->name('mahasiswa.proyek.edit');
    Route::put('/mahasiswa/proyek/{proyek}', [ProyekController::class, 'update'])->name('mahasiswa.proyek.update');
    Route::delete('/mahasiswa/proyek/{proyek}', [ProyekController::class, 'destroy'])->name('mahasiswa.proyek.destroy');
    Route::get('/mahasiswa/organisasi', [OrganisasiController::class, 'index'])->name('mahasiswa.organisasi');
    Route::post('/mahasiswa/organisasi', [OrganisasiController::class, 'store'])->name('mahasiswa.organisasi.store');
    Route::get('/mahasiswa/organisasi/{organisasi}/edit', [OrganisasiController::class, 'edit'])->name('mahasiswa.organisasi.edit');
    Route::put('/mahasiswa/organisasi/{organisasi}', [OrganisasiController::class, 'update'])->name('mahasiswa.organisasi.update');
    Route::delete('/mahasiswa/organisasi/{organisasi}', [OrganisasiController::class, 'destroy'])->name('mahasiswa.organisasi.destroy');
    Route::get('/mahasiswa/lomba', [LombaController::class, 'index'])->name('mahasiswa.lomba');
    Route::post('/mahasiswa/lomba', [LombaController::class, 'store'])->name('mahasiswa.lomba.store');
    Route::get('/mahasiswa/lomba/{lomba}/edit', [LombaController::class, 'edit'])->name('mahasiswa.lomba.edit');
    Route::put('/mahasiswa/lomba/{lomba}', [LombaController::class, 'update'])->name('mahasiswa.lomba.update');
    Route::delete('/mahasiswa/lomba/{lomba}', [LombaController::class, 'destroy'])->name('mahasiswa.lomba.destroy');
    Route::get('/mahasiswa/validasi', [StatusValidasiController::class, 'index'])->name('mahasiswa.validasi');
    Route::post('/mahasiswa/validasi/{validasi}/resubmit', [StatusValidasiController::class, 'resubmit'])->name('mahasiswa.validasi.resubmit');
    Route::post('/mahasiswa/aktivitas', [AktivitasController::class, 'store'])->name('mahasiswa.aktivitas.store');
});
