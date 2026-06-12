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

        $kontrak = Kontrak::where('penyewa_id', $user->id)->aktif()->with('unit')->first();

        $stats = [
            'kontrak_aktif'  => $kontrak ? 1 : 0,
            'tagihan_belum'  => $kontrak ? Tagihan::where('kontrak_id', $kontrak->id)->where('status', 'belum_bayar')->count() : 0,
            'kerusakan_aktif'=> $kontrak ? LaporanKerusakan::where('kontrak_id', $kontrak->id)->whereNotIn('status', ['ditutup'])->count() : 0,
        ];

        return view('penyewa.dashboard', compact('stats', 'kontrak'));
    }
}
