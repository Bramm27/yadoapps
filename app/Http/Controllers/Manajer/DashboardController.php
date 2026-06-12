<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\PermohonanSewa;
use App\Models\Kontrak;
use App\Models\Tagihan;
use App\Models\LaporanKerusakan;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_unit'       => Unit::count(),
            'unit_tersedia'    => Unit::tersedia()->count(),
            'permohonan_baru'  => PermohonanSewa::where('status', 'pending')->count(),
            'kontrak_aktif'    => Kontrak::aktif()->count(),
            'tagihan_belum'    => Tagihan::where('status', 'belum_bayar')->count(),
            'tagihan_konfirmasi'=> Tagihan::where('status', 'menunggu_konfirmasi')->count(),
            'kerusakan_baru'   => LaporanKerusakan::where('status', 'dilaporkan')->count(),
        ];

        return view('manajer.dashboard', compact('stats'));
    }
}
