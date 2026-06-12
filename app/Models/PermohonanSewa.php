<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermohonanSewa extends Model
{
    use SoftDeletes;

    protected $table = 'permohonan_sewa';
    protected $fillable = [
        'unit_id', 'penyewa_id', 'dokumen_ktp',
        'catatan', 'status', 'alasan_tolak',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function penyewa()
    {
        return $this->belongsTo(User::class, 'penyewa_id');
    }

    public function dokumen()
    {
        return $this->hasMany(PermohonanDokumen::class, 'permohonan_id');
    }
}
