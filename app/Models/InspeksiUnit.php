<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspeksiUnit extends Model
{
    protected $table = 'inspeksi_unit';
    protected $fillable = [
        'unit_id', 'kontrak_id', 'manajer_id', 'teknisi_id',
        'tanggal_inspeksi', 'kondisi', 'catatan', 'biaya_perbaikan',
    ];

    protected $casts = [
        'tanggal_inspeksi' => 'date',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function kontrak()
    {
        return $this->belongsTo(Kontrak::class);
    }

    public function manajer()
    {
        return $this->belongsTo(User::class, 'manajer_id');
    }

    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }
}
