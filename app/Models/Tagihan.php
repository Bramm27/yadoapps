<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $fillable = [
        'kontrak_id', 'periode_bulan', 'jumlah_sewa',
        'jumlah_listrik', 'jumlah_air', 'jatuh_tempo', 'status',
    ];

    protected $casts = [
        'periode_bulan' => 'date',
        'jatuh_tempo'   => 'date',
    ];

    // Accessor: total = sewa + listrik + air
    public function getTotalAttribute(): float
    {
        return $this->jumlah_sewa + $this->jumlah_listrik + $this->jumlah_air;
    }

    public function kontrak()
    {
        return $this->belongsTo(Kontrak::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
