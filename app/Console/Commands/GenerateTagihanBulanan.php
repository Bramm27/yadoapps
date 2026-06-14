<?php
// app/Console/Commands/GenerateTagihanBulanan.php

namespace App\Console\Commands;

use App\Services\TagihanGenerator;
use Illuminate\Console\Command;

class GenerateTagihanBulanan extends Command
{
    protected $signature   = 'tagihan:generate-bulanan';
    protected $description = 'Generate tagihan bulanan untuk semua kontrak aktif (jalankan tgl 1 tiap bulan)';

    public function handle(TagihanGenerator $generator): int
    {
        $this->info('Memulai generate tagihan bulanan...');

        $jumlah = $generator->generateBulanan();

        $this->info("✅ Berhasil generate {$jumlah} tagihan.");

        return Command::SUCCESS;
    }
}
