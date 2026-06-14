<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran'; // ← tambah ini

    protected $fillable = [
        'tagihan_id', 'dikonfirmasi_oleh', 'jumlah_dibayar',
        'denda_dikenakan', 'metode', 'bukti_transfer',
        'tanggal_bayar', 'dikonfirmasi_at', 'catatan',
    ];

    protected $casts = [
        'tanggal_bayar'   => 'datetime',
        'dikonfirmasi_at' => 'datetime',
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function dikonfirmasiOleh()
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }
}
