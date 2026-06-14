<?php
// app/Services/PembayaranService.php

namespace App\Services;

use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PembayaranService
{
    public function __construct(
        private readonly DendaCalculator $dendaCalculator,
        private readonly NotifikasiService $notifikasiService,
    ) {}

    public function konfirmasi(Tagihan $tagihan, User $manajer): void
    {
        // Guard: jangan proses ulang yang sudah lunas/terlambat
        if (in_array($tagihan->status, ['lunas', 'terlambat'])) {
            return;
        }

        $pembayaran = $tagihan->pembayaran()->latest()->first();

        if (!$pembayaran) return;

        DB::transaction(function () use ($tagihan, $pembayaran, $manajer) {
            // Denda dihitung terpusat di DendaCalculator
            $denda = $this->dendaCalculator->hitung($tagihan);

            $pembayaran->update([
                'denda_dikenakan'   => $denda,
                'dikonfirmasi_oleh' => $manajer->id,
                'dikonfirmasi_at'   => now(),
            ]);

            // Status terlambat jika ada denda, lunas jika tidak
            $tagihan->update([
                'status' => $denda > 0 ? 'terlambat' : 'lunas',
            ]);

            // Notifikasi ke penyewa
            $penyewa  = $tagihan->kontrak->penyewa;
            $periode  = $tagihan->periode_bulan->format('F Y');

            $this->notifikasiService->kirim(
                $penyewa,
                $denda > 0 ? 'Pembayaran Dikonfirmasi (Ada Denda)' : 'Pembayaran Dikonfirmasi',
                $denda > 0
                    ? "Tagihan {$periode} dikonfirmasi. Denda terlambat: Rp " . number_format($denda, 0, ',', '.')
                    : "Tagihan {$periode} telah lunas dikonfirmasi.",
                'pembayaran',
                $tagihan
            );
        });
    }
}
