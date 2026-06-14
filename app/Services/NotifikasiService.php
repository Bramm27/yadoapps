<?php
// app/Services/NotifikasiService.php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class NotifikasiService
{
    public function kirim(
        User $user,
        string $judul,
        string $pesan,
        string $tipe,
        ?Model $ref = null
    ): Notifikasi {
        return Notifikasi::create([
            'user_id'         => $user->id,
            'judul'           => $judul,
            'pesan'           => $pesan,
            'tipe'            => $tipe,
            'notifiable_id'   => $ref?->id,
            'notifiable_type' => $ref ? get_class($ref) : null,
            'is_read'         => 0,
        ]);
    }

    public function kirimKeMultiple(
        iterable $users,
        string $judul,
        string $pesan,
        string $tipe,
        ?Model $ref = null
    ): void {
        foreach ($users as $user) {
            $this->kirim($user, $judul, $pesan, $tipe, $ref);
        }
    }
}
