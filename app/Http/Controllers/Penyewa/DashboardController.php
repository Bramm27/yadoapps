<?php
namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Kontrak;
use App\Models\Tagihan;
use App\Models\LaporanKerusakan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Ambil semua kontrak aktif penyewa
        $kontrakAktif = Kontrak::where('penyewa_id', $user->id)
            ->aktif()
            ->with('unit')
            ->latest()
            ->get();

        // Kontrak terbaru untuk ditampilkan di card utama
        $kontrak = $kontrakAktif->first();

        $kontrakIds = $kontrakAktif->pluck('id');

        $stats = [
            'kontrak_aktif'   => $kontrakAktif->count(),
            'tagihan_belum'   => $kontrakIds->isNotEmpty()
                ? Tagihan::whereIn('kontrak_id', $kontrakIds)
                    ->whereIn('status', ['belum_bayar', 'menunggu_konfirmasi'])
                    ->count()
                : 0,
            'kerusakan_aktif' => $kontrakIds->isNotEmpty()
                ? LaporanKerusakan::whereIn('kontrak_id', $kontrakIds)
                    ->whereNotIn('status', ['ditutup'])
                    ->count()
                : 0,
        ];

        return view('penyewa.dashboard', compact('stats', 'kontrak', 'kontrakAktif'));
    }
}
