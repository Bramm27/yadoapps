<?php
// app/Console/Commands/SendKontrakReminder.php

namespace App\Console\Commands;

use App\Models\Kontrak;
use App\Models\User;
use App\Services\NotifikasiService;
use Illuminate\Console\Command;

class SendKontrakReminder extends Command
{
    protected $signature   = 'kontrak:send-reminder';
    protected $description = 'Kirim reminder H-30 sebelum kontrak berakhir ke manajer & penyewa';

    public function handle(NotifikasiService $notif): int
    {
        $this->info('Memeriksa kontrak yang akan berakhir...');

        $kontrakHabis = Kontrak::aktif()
            ->with(['penyewa', 'unit', 'manajer'])
            ->whereBetween('tanggal_selesai', [
                now()->addDays(29)->startOfDay(),
                now()->addDays(30)->endOfDay(),
            ])
            ->get();

        $count = 0;

        foreach ($kontrakHabis as $kontrak) {
            $sisaHari = now()->diffInDays($kontrak->tanggal_selesai);
            $pesan    = "Kontrak {$kontrak->nomor_kontrak} untuk unit {$kontrak->unit->kode_unit} akan berakhir dalam {$sisaHari} hari ({$kontrak->tanggal_selesai->format('d M Y')}).";

            // Notifikasi penyewa
            $notif->kirim(
                $kontrak->penyewa,
                'Kontrak Akan Segera Berakhir',
                $pesan,
                'kontrak',
                $kontrak
            );

            // Notifikasi manajer
            if ($kontrak->manajer) {
                $notif->kirim(
                    $kontrak->manajer,
                    'Reminder: Kontrak Hampir Habis',
                    $pesan,
                    'kontrak',
                    $kontrak
                );
            }

            $count++;
        }

        $this->info("✅ Reminder dikirim untuk {$count} kontrak.");

        return Command::SUCCESS;
    }
}
