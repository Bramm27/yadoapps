<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaporanKerusakan extends Model
{
    use SoftDeletes;

    protected $table = 'laporan_kerusakan';
    protected $fillable = [
        'kontrak_id', 'teknisi_id', 'manajer_id', 'judul',
        'deskripsi', 'urgensi', 'status', 'biaya_perbaikan',
        'catatan_teknisi', 'tanggal_selesai', 'konfirmasi_penyewa',
    ];

    protected $casts = [
        'tanggal_selesai'    => 'date',
        'konfirmasi_penyewa' => 'boolean',
    ];

    public function kontrak()
    {
        return $this->belongsTo(Kontrak::class);
    }

    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function manajer()
    {
        return $this->belongsTo(User::class, 'manajer_id');
    }

    public function foto()
    {
        return $this->hasMany(LaporanFoto::class, 'laporan_id');
    }
}
