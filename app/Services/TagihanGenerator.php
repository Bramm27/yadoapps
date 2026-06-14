<?php
// app/Services/TagihanGenerator.php

namespace App\Services;

use App\Models\Kontrak;
use App\Models\Tagihan;

class TagihanGenerator
{
    public function __construct(
        private readonly NotifikasiService $notifikasiService,
    ) {}

    public function generateBulanan(): int
    {
        $generated = 0;

        Kontrak::aktif()
            ->with(['penyewa', 'unit'])
            ->each(function (Kontrak $kontrak) use (&$generated) {
                if ($this->sudahAda($kontrak)) return;

                $tagihan = Tagihan::create([
                    'kontrak_id'    => $kontrak->id,
                    'periode_bulan' => now()->startOfMonth(),
                    'jumlah_sewa'   => $kontrak->harga_sewa_kontrak,
                    'jumlah_listrik'=> 0,
                    'jumlah_air'    => 0,
                    'jatuh_tempo'   => now()->day(10), // jatuh tempo tgl 10
                    'status'        => 'belum_bayar',
                ]);

                // Notifikasi penyewa
                $periode = now()->format('F Y');
                $this->notifikasiService->kirim(
                    $kontrak->penyewa,
                    'Tagihan Bulanan Tersedia',
                    "Tagihan sewa unit {$kontrak->unit->kode_unit} periode {$periode} telah diterbitkan. Jatuh tempo: " . now()->day(10)->format('d M Y'),
                    'tagihan',
                    $tagihan
                );

                $generated++;
            });

        return $generated;
    }

    private function sudahAda(Kontrak $kontrak): bool
    {
        return $kontrak->tagihan()
            ->where('periode_bulan', now()->startOfMonth())
            ->exists();
    }
}
