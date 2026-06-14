<?php
// app/Observers/KontrakObserver.php

namespace App\Observers;

use App\Models\Kontrak;

class KontrakObserver
{
    public function created(Kontrak $kontrak): void
    {
        // Kontrak baru dibuat → unit menjadi "disewa"
        $kontrak->unit->update(['status' => 'disewa']);
    }

    public function updated(Kontrak $kontrak): void
    {
        if ($kontrak->isDirty('status') && $kontrak->status === 'selesai') {
            // Kontrak selesai → unit kembali "tersedia"
            $kontrak->unit->update(['status' => 'tersedia']);
        }

        if ($kontrak->isDirty('status') && $kontrak->status === 'dibatalkan') {
            // Kontrak dibatalkan → unit kembali "tersedia"
            $kontrak->unit->update(['status' => 'tersedia']);
        }
    }
}
