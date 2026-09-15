<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InputController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\GiController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\PenanggungJawabController;

// ============ QR UNIVERSAL & PER-GI ============
Route::get('/input', [InputController::class, 'showUniversal'])->name('input.universal');
Route::get('/input/gi/{gi}', [InputController::class, 'showGi'])->name('input.gi');
Route::post('/input', [InputController::class, 'storeUniversal'])->name('input.universal.store');

// Unduh/Lihat PDF laporan langsung setelah kirim — tanpa login, dijaga oleh
// kode_akses acak (mirip link rahasia) supaya tidak sembarang orang bisa buka.
Route::get('/laporan-saya/{kode}/pdf', [InputController::class, 'downloadPdfPublic'])->name('input.pdf.publik');
Route::get('/laporan-saya/{kode}/view', [InputController::class, 'streamPdfPublic'])->name('input.pdf.publik.view');

// ============ (LAMA) Halaman INPUT per-token petugas — tetap aktif untuk kompatibilitas ============
Route::get('/input/{token}', [InputController::class, 'show'])->name('input.show');
Route::post('/input/{token}', [InputController::class, 'store'])->name('input.store');

// Petugas hanya bisa lihat & download laporan miliknya sendiri (bukan milik petugas lain)
Route::get('/input/{token}/laporan', [InputController::class, 'riwayat'])->name('input.riwayat');
Route::get('/input/{token}/laporan/{inspection}/pdf', [InputController::class, 'downloadPdf'])->name('input.pdf');
Route::get('/input/{token}/laporan/{inspection}/view', [InputController::class, 'streamPdf'])->name('input.pdf.view');

// ============ Login ADMIN (Nama + NIP) ============
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// ============ Area ADMIN (butuh login guard "admin") ============
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan-export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export');
    Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])->name('laporan.show');
    Route::get('/laporan/{laporan}/pdf', [LaporanController::class, 'downloadPdf'])->name('laporan.pdf');
    Route::get('/laporan/{laporan}/view', [LaporanController::class, 'streamPdf'])->name('laporan.pdf.view');
    Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('laporan.destroy');

    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::post('/petugas/{petugas}/toggle', [PetugasController::class, 'toggle'])->name('petugas.toggle');

    Route::get('/gi', [GiController::class, 'index'])->name('gi.index');
    Route::post('/gi', [GiController::class, 'store'])->name('gi.store');

    // Kelola master WHO (penanggung jawab) — hanya admin yang bisa tambah/hapus
    Route::get('/who', [PenanggungJawabController::class, 'index'])->name('who.index');
    Route::post('/who', [PenanggungJawabController::class, 'store'])->name('who.store');
    Route::delete('/who/{who}', [PenanggungJawabController::class, 'destroy'])->name('who.destroy');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil', [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::post('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

Route::get('/', fn () => redirect()->route('admin.login'));
