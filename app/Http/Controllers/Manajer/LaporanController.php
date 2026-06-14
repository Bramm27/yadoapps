<?php
namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Kontrak;
use App\Models\Unit;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Cache;

class LaporanController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('manajer.laporan.stats', 300, function () {
            // Total pendapatan = semua tagihan lunas + terlambat (sudah dikonfirmasi)
            $tagihanSelesai = Tagihan::whereIn('status', ['lunas', 'terlambat'])->get();
            $totalPendapatan = $tagihanSelesai->sum(fn($t) => $t->total);

            // Total denda terkumpul
            $totalDenda = Pembayaran::whereNotNull('dikonfirmasi_at')
                ->sum('denda_dikenakan');

            return [
                'total_pendapatan' => $totalPendapatan,
                'total_denda'      => $totalDenda,
                'total_kontrak'    => Kontrak::count(),
                'kontrak_aktif'    => Kontrak::aktif()->count(),
                'kontrak_selesai'  => Kontrak::where('status', 'selesai')->count(),
                'unit_tersedia'    => Unit::tersedia()->count(),
                'tagihan_pending'  => Tagihan::where('status', 'menunggu_konfirmasi')->count(),
                'tagihan_terlambat'=> Tagihan::where('status', 'terlambat')->count(),
            ];
        });

        // 10 pembayaran terkonfirmasi terbaru (lebih akurat dari tagihan lunas)
        $tagihan_lunas = Tagihan::with(['kontrak.unit', 'kontrak.penyewa'])
            ->whereIn('status', ['lunas', 'terlambat'])
            ->latest()
            ->take(10)
            ->get();

        // COALESCE agar NULL tidak merusak SUM
        $rekapBulanan = \DB::select("
            SELECT
                DATE_FORMAT(periode_bulan, '%Y-%m') as bulan,
                COUNT(*) as jumlah_tagihan,
                SUM(COALESCE(jumlah_sewa, 0) + COALESCE(jumlah_listrik, 0) + COALESCE(jumlah_air, 0)) as total
            FROM tagihan
            WHERE status IN ('lunas', 'terlambat')
            GROUP BY bulan
            ORDER BY bulan DESC
            LIMIT 6
        ");
        return view('manajer.laporan', compact('stats', 'tagihan_lunas', 'rekapBulanan'));
    }
}
