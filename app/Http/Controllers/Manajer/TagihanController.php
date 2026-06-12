<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Services\PembayaranService;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function __construct(
        private readonly PembayaranService $pembayaranService
    ) {}

    public function index(Request $request)
    {
        $tagihan = Tagihan::with(['kontrak.unit', 'kontrak.penyewa'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        return view('manajer.tagihan.index', compact('tagihan'));
    }

    public function show(Tagihan $tagihan)
    {
        $tagihan->load(['kontrak.unit', 'kontrak.penyewa', 'pembayaran']);
        return view('manajer.tagihan.show', compact('tagihan'));
    }

    public function konfirmasi(Tagihan $tagihan)
    {
        if ($tagihan->status !== 'menunggu_konfirmasi') {
            return back()->with('error', 'Tagihan tidak dalam status menunggu konfirmasi.');
        }

        $this->pembayaranService->konfirmasi($tagihan, auth()->user());

        return back()->with('success', 'Pembayaran dikonfirmasi.');
    }
}
