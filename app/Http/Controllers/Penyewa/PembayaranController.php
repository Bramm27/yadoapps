<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function store(Request $request, Tagihan $tagihan)
    {
        if ($tagihan->kontrak->penyewa_id !== auth()->id()) abort(403);

        $request->validate([
            'jumlah_dibayar' => 'required|numeric|min:1',
            'metode'         => 'required|in:transfer,tunai,qris',
            'bukti_transfer' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('bukti_transfer')) {
            $path = $request->file('bukti_transfer')->store('pembayaran/bukti', 'public');
        }

        Pembayaran::create([
            'tagihan_id'    => $tagihan->id,
            'jumlah_dibayar'=> $request->jumlah_dibayar,
            'metode'        => $request->metode,
            'bukti_transfer'=> $path,
            'tanggal_bayar' => now(),
        ]);

        $tagihan->update(['status' => 'menunggu_konfirmasi']);

        return redirect()->route('penyewa.tagihan.show', $tagihan)
            ->with('success', 'Bukti pembayaran berhasil dikirim.');
    }
}
