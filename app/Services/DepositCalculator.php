<?php
// app/Services/DepositCalculator.php

namespace App\Services;

use App\Models\InspeksiUnit;
use App\Models\Kontrak;

class DepositCalculator
{
    public function hitung(InspeksiUnit $inspeksi, Kontrak $kontrak): array
    {
        $depositAwal    = $kontrak->jumlah_deposit;
        $biayaPerbaikan = $inspeksi->biaya_perbaikan;

        // Potongan tidak boleh melebihi deposit awal
        $potongan       = min($biayaPerbaikan, $depositAwal);
        $kembalian      = max(0, $depositAwal - $potongan);

        return [
            'deposit_awal'   => $depositAwal,
            'biaya_perbaikan'=> $biayaPerbaikan,
            'potongan'       => $potongan,
            'kembalian'      => $kembalian,
            'kondisi'        => $inspeksi->kondisi,
        ];
    }

    public function simpanHasil(InspeksiUnit $inspeksi, Kontrak $kontrak): void
    {
        $hasil = $this->hitung($inspeksi, $kontrak);

        $depositStatus = match(true) {
            $hasil['potongan'] > 0 && $hasil['kembalian'] > 0 => 'dipotong',
            $hasil['potongan'] >= $hasil['deposit_awal']      => 'dipotong',
            default                                            => 'dikembalikan',
        };

        $kontrak->update([
            'potongan_deposit' => $hasil['potongan'],
            'deposit_status'   => $depositStatus,
            'status'           => 'selesai', // ini akan trigger KontrakObserver
        ]);
    }
}
