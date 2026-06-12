<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kontrak extends Model
{
    use SoftDeletes;

    protected $table = 'kontrak';
    protected $fillable = [
        'unit_id', 'penyewa_id', 'manajer_id', 'nomor_kontrak',
        'tanggal_mulai', 'tanggal_selesai', 'harga_sewa_kontrak',
        'jumlah_deposit', 'deposit_status', 'potongan_deposit',
        'status', 'file_kontrak',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function penyewa()
    {
        return $this->belongsTo(User::class, 'penyewa_id');
    }

    public function manajer()
    {
        return $this->belongsTo(User::class, 'manajer_id');
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class);
    }

    public function laporanKerusakan()
    {
        return $this->hasMany(LaporanKerusakan::class);
    }

    public function inspeksi()
    {
        return $this->hasMany(InspeksiUnit::class);
    }
}
