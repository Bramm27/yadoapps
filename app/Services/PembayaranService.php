<?php

namespace App\Services;

use App\Models\Tagihan;
use App\Models\User;
use Carbon\Carbon;

class PembayaranService
{
    public function konfirmasi(Tagihan $tagihan, User $manajer): void
    {
        $pembayaran = $tagihan->pembayaran()->latest()->first();

        if (!$pembayaran) return;

        $denda = 0;
        if ($pembayaran->tanggal_bayar > $tagihan->jatuh_tempo) {
            $selisihHari = Carbon::parse($tagihan->jatuh_tempo)
                ->diffInDays($pembayaran->tanggal_bayar);
            $denda = $selisihHari * ($tagihan->jumlah_sewa * 0.001);
        }

        $pembayaran->update([
            'denda_dikenakan'  => $denda,
            'dikonfirmasi_oleh'=> $manajer->id,
            'dikonfirmasi_at'  => now(),
        ]);

        $tagihan->update(['status' => 'lunas']);
    }
}
