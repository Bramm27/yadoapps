<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Kontrak;

class PendapatanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $kontrak = Kontrak::whereHas('unit', fn($q) => $q->where('pemilik_id', $user->id))
            ->with(['unit', 'penyewa'])
            ->aktif()
            ->get();

        $tagihan_lunas = Tagihan::whereHas('kontrak.unit', fn($q) => $q->where('pemilik_id', $user->id))
            ->where('status', 'lunas')
            ->with(['kontrak.unit'])
            ->latest()
            ->paginate(15);

        $total = $tagihan_lunas->sum('jumlah_sewa');

        return view('pemilik.pendapatan', compact('kontrak', 'tagihan_lunas', 'total'));
    }
}
