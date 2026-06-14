<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Landing
Route::get('/', function () {
    if (auth()->check()) {
        $route = match(auth()->user()->role) {
            'manajer' => 'manajer.dashboard',
            'pemilik' => 'pemilik.dashboard',
            'penyewa' => 'penyewa.dashboard',
            'teknisi' => 'teknisi.dashboard',
            default   => 'login',
        };
        return redirect()->route($route);
    }
    return redirect()->route('login');
})->name('home');

require __DIR__.'/auth.php';

// ── Penyewa ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:penyewa'])->prefix('penyewa')->name('penyewa.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Penyewa\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('permohonan', \App\Http\Controllers\Penyewa\PermohonanController::class)->only(['index','create','store']);
    Route::resource('tagihan', \App\Http\Controllers\Penyewa\TagihanController::class)->only(['index','show']);
    Route::post('tagihan/{tagihan}/bayar', [\App\Http\Controllers\Penyewa\PembayaranController::class, 'store'])->name('tagihan.bayar');
    Route::resource('kerusakan', \App\Http\Controllers\Penyewa\LaporanKerusakanController::class)->only(['index','create','store','show'])->parameters(['kerusakan' => 'laporan']);
    Route::patch('kerusakan/{laporan}/konfirmasi', [\App\Http\Controllers\Penyewa\LaporanKerusakanController::class, 'konfirmasi'])->name('kerusakan.konfirmasi');
    Route::get('notifikasi',                [\App\Http\Controllers\Penyewa\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('notifikasi/{notif}/read', [\App\Http\Controllers\Penyewa\NotifikasiController::class, 'markRead'])->name('notifikasi.read');
    Route::patch('notifikasi/read-all',     [\App\Http\Controllers\Penyewa\NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');
    Route::get('notifikasi/unread-count',   [\App\Http\Controllers\Penyewa\NotifikasiController::class, 'unreadCount'])->name('notifikasi.unread-count'); // ← TAMBAH

    Route::get('profile',          [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile',        [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::patch('profile/password',[\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ── Manajer ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:manajer'])->prefix('manajer')->name('manajer.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Manajer\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('unit', \App\Http\Controllers\Manajer\UnitController::class);
    Route::resource('permohonan', \App\Http\Controllers\Manajer\PermohonanController::class)->only(['index','show']);
    Route::patch('permohonan/{permohonan}/setujui', [\App\Http\Controllers\Manajer\PermohonanController::class, 'setujui'])->name('permohonan.setujui');
    Route::patch('permohonan/{permohonan}/tolak',   [\App\Http\Controllers\Manajer\PermohonanController::class, 'tolak'])->name('permohonan.tolak');
    Route::resource('kontrak', \App\Http\Controllers\Manajer\KontrakController::class)->only(['index','show','store']);
    Route::get('kontrak/{kontrak}/pdf', [\App\Http\Controllers\Manajer\KontrakController::class, 'downloadPdf'])->name('kontrak.pdf');

    Route::resource('tagihan', \App\Http\Controllers\Manajer\TagihanController::class)->only(['index','show']);
    Route::post('tagihan/{tagihan}/konfirmasi', [\App\Http\Controllers\Manajer\TagihanController::class, 'konfirmasi'])->name('tagihan.konfirmasi');
    Route::get('tagihan/{tagihan}/edit',   [\App\Http\Controllers\Manajer\TagihanController::class, 'edit'])->name('tagihan.edit');
    Route::patch('tagihan/{tagihan}',      [\App\Http\Controllers\Manajer\TagihanController::class, 'update'])->name('tagihan.update');

    Route::resource('kerusakan', \App\Http\Controllers\Manajer\LaporanKerusakanController::class)->only(['index','show'])->parameters(['kerusakan' => 'laporan']);
    Route::patch('kerusakan/{laporan}/assign', [\App\Http\Controllers\Manajer\LaporanKerusakanController::class, 'assign'])->name('kerusakan.assign');
    Route::resource('inspeksi', \App\Http\Controllers\Manajer\InspeksiController::class);
    Route::get('laporan', [\App\Http\Controllers\Manajer\LaporanController::class, 'index'])->name('laporan');
    // ← TAMBAH semua ini (notifikasi manajer)
    Route::get('notifikasi/unread-count',   [\App\Http\Controllers\Manajer\NotifikasiController::class, 'unreadCount'])->name('notifikasi.unread-count');
    Route::get('notifikasi',                [\App\Http\Controllers\Manajer\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('notifikasi/{notif}/read', [\App\Http\Controllers\Manajer\NotifikasiController::class, 'markRead'])->name('notifikasi.read');
    Route::patch('notifikasi/read-all',     [\App\Http\Controllers\Manajer\NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');

    Route::resource('pengguna', \App\Http\Controllers\Manajer\PenggunaController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::patch('pengguna/{pengguna}/toggle-active', [\App\Http\Controllers\Manajer\PenggunaController::class, 'toggleActive'])->name('pengguna.toggle-active');

    Route::get('profile',          [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile',        [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::patch('profile/password',[\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ── Pemilik ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Pemilik\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('unit', \App\Http\Controllers\Pemilik\UnitController::class);
    Route::get('pendapatan', [\App\Http\Controllers\Pemilik\PendapatanController::class, 'index'])->name('pendapatan');

    Route::get('profile',          [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile',        [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::patch('profile/password',[\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ── Teknisi ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Teknisi\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('tugas', \App\Http\Controllers\Teknisi\TugasController::class)->only(['index','show'])->parameters(['tugas' => 'laporan']);
    Route::patch('tugas/{laporan}/selesai', [\App\Http\Controllers\Teknisi\TugasController::class, 'selesai'])->name('tugas.selesai');

    Route::get('profile',          [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile',        [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::patch('profile/password',[\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});
