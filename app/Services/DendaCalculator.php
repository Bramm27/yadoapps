<?php
// app/Services/DendaCalculator.php

namespace App\Services;

use App\Models\Tagihan;

class DendaCalculator
{
    // Nilai bisa dipindah ke config/griya.php jika perlu
    private const DENDA_PER_HARI = 50000; // Rp 50.000/hari

    public function hitung(Tagihan $tagihan): float
    {
        // Hitung selisih hari: negatif = sudah lewat jatuh tempo
        $selisih = now()->startOfDay()->diffInDays(
            $tagihan->jatuh_tempo->startOfDay(),
            false
        );

        // Jika selisih negatif → terlambat → kena denda
        return $selisih < 0
            ? abs($selisih) * self::DENDA_PER_HARI
            : 0.0;
    }
}
