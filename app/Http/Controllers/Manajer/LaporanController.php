<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Kontrak;
use App\Models\Unit;

class LaporanController extends Controller
{
    public function index()
    {
        $stats = [
            'total_pendapatan' => Tagihan::where('status', 'lunas')->sum('jumlah_sewa'),
            'total_kontrak'    => Kontrak::count(),
            'kontrak_aktif'    => Kontrak::aktif()->count(),
            'unit_tersedia'    => Unit::tersedia()->count(),
        ];

        $tagihan_lunas = Tagihan::with(['kontrak.unit', 'kontrak.penyewa'])
            ->where('status', 'lunas')
            ->latest()
            ->take(10)
            ->get();

        return view('manajer.laporan', compact('stats', 'tagihan_lunas'));
    }
}
