<?php
namespace App\Services;

use App\Models\Unit;
use App\Models\UnitTipe;

class KodeUnitGenerator
{
    private const PREFIX_MAP = [
        'kontrakan' => 'K',
        'kos'       => 'S',
        'ruko'      => 'R',
    ];

    public function generate(int $unitTipeId): string
    {
        $tipe   = UnitTipe::findOrFail($unitTipeId);
        $prefix = self::PREFIX_MAP[strtolower($tipe->nama)] ?? 'U';

        // Hitung unit dengan prefix yang sama
        $count = Unit::where('kode_unit', 'like', "GRP-{$prefix}%")->count();
        $urutan = str_pad($count + 1, 2, '0', STR_PAD_LEFT);

        // Pastikan tidak duplicate
        $kode = "GRP-{$prefix}{$urutan}";
        while (Unit::where('kode_unit', $kode)->exists()) {
            $count++;
            $urutan = str_pad($count + 1, 2, '0', STR_PAD_LEFT);
            $kode   = "GRP-{$prefix}{$urutan}";
        }

        return $kode;
    }
}
