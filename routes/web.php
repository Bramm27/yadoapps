<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Landing
Route::get('/', function () {
    return view('welcome');
})->name('home');

require __DIR__.'/auth.php';

// ── Penyewa ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:penyewa'])->prefix('penyewa')->name('penyewa.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Penyewa\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('permohonan', \App\Http\Controllers\Penyewa\PermohonanController::class)->only(['index','create','store']);
    Route::resource('tagihan', \App\Http\Controllers\Penyewa\TagihanController::class)->only(['index','show']);
    Route::post('tagihan/{tagihan}/bayar', [\App\Http\Controllers\Penyewa\PembayaranController::class, 'store'])->name('tagihan.bayar');
    Route::resource('kerusakan', \App\Http\Controllers\Penyewa\LaporanKerusakanController::class)->only(['index','create','store','show'])->parameters(['kerusakan' => 'laporan']);    Route::patch('kerusakan/{laporan}/konfirmasi', [\App\Http\Controllers\Penyewa\LaporanKerusakanController::class, 'konfirmasi'])->name('kerusakan.konfirmasi');
    Route::get('notifikasi', [\App\Http\Controllers\Penyewa\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('notifikasi/{notif}/read', [\App\Http\Controllers\Penyewa\NotifikasiController::class, 'markRead'])->name('notifikasi.read');
    Route::patch('notifikasi/read-all', [\App\Http\Controllers\Penyewa\NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');
});

// ── Manajer ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:manajer'])->prefix('manajer')->name('manajer.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Manajer\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('unit', \App\Http\Controllers\Manajer\UnitController::class);
    Route::resource('permohonan', \App\Http\Controllers\Manajer\PermohonanController::class)->only(['index','show']);
    Route::patch('permohonan/{permohonan}/setujui', [\App\Http\Controllers\Manajer\PermohonanController::class, 'setujui'])->name('permohonan.setujui');
    Route::patch('permohonan/{permohonan}/tolak', [\App\Http\Controllers\Manajer\PermohonanController::class, 'tolak'])->name('permohonan.tolak');
    Route::resource('kontrak', \App\Http\Controllers\Manajer\KontrakController::class)->only(['index','show','store']);
    Route::resource('tagihan', \App\Http\Controllers\Manajer\TagihanController::class)->only(['index','show']);
    Route::post('tagihan/{tagihan}/konfirmasi', [\App\Http\Controllers\Manajer\TagihanController::class, 'konfirmasi'])->name('tagihan.konfirmasi');
    Route::resource('kerusakan', \App\Http\Controllers\Manajer\LaporanKerusakanController::class)->only(['index','show'])->parameters(['kerusakan' => 'laporan']);    Route::patch('kerusakan/{laporan}/assign', [\App\Http\Controllers\Manajer\LaporanKerusakanController::class, 'assign'])->name('kerusakan.assign');
    Route::resource('inspeksi', \App\Http\Controllers\Manajer\InspeksiController::class);
    Route::get('laporan', [\App\Http\Controllers\Manajer\LaporanController::class, 'index'])->name('laporan');
});

// ── Pemilik ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Pemilik\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('unit', \App\Http\Controllers\Pemilik\UnitController::class);
    Route::get('pendapatan', [\App\Http\Controllers\Pemilik\PendapatanController::class, 'index'])->name('pendapatan');
});

// ── Teknisi ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Teknisi\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('tugas', \App\Http\Controllers\Teknisi\TugasController::class)->only(['index','show'])->parameters(['tugas' => 'laporan']);
    Route::patch('tugas/{laporan}/selesai', [\App\Http\Controllers\Teknisi\TugasController::class, 'selesai'])->name('tugas.selesai');
});
