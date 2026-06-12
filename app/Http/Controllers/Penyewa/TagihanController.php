<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Kontrak;

class TagihanController extends Controller
{
    public function index()
    {
        $kontrak = Kontrak::where('penyewa_id', auth()->id())->aktif()->first();

        $tagihan = $kontrak
            ? Tagihan::where('kontrak_id', $kontrak->id)->latest()->paginate(15)
            : collect();

        return view('penyewa.tagihan.index', compact('tagihan'));
    }

    public function show(Tagihan $tagihan)
    {
        if ($tagihan->kontrak->penyewa_id !== auth()->id()) abort(403);
        $tagihan->load(['kontrak.unit', 'pembayaran']);
        return view('penyewa.tagihan.show', compact('tagihan'));
    }
}
