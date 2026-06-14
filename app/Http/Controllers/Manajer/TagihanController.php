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

    public function edit(Tagihan $tagihan)
    {
        if (!in_array($tagihan->status, ['belum_bayar', 'menunggu_konfirmasi'])) {
            return redirect()->route('manajer.tagihan.show', $tagihan)
                ->with('error', 'Tagihan yang sudah lunas tidak dapat diedit.');
        }

        $tagihan->load(['kontrak.unit', 'kontrak.penyewa']);
        return view('manajer.tagihan.edit', compact('tagihan'));
    }

    public function update(Request $request, Tagihan $tagihan)
    {
        if (!in_array($tagihan->status, ['belum_bayar', 'menunggu_konfirmasi'])) {
            return redirect()->route('manajer.tagihan.show', $tagihan)
                ->with('error', 'Tagihan yang sudah lunas tidak dapat diedit.');
        }

        $request->validate([
            'jumlah_listrik' => 'required|numeric|min:0',
            'jumlah_air'     => 'required|numeric|min:0',
            'jatuh_tempo'    => 'required|date',
        ]);

        $tagihan->update([
            'jumlah_listrik' => $request->jumlah_listrik,
            'jumlah_air'     => $request->jumlah_air,
            'jatuh_tempo'    => $request->jatuh_tempo,
        ]);

        return redirect()->route('manajer.tagihan.show', $tagihan)
            ->with('success', 'Tagihan berhasil diupdate.');
    }
}
