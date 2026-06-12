<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'pemilik_id', 'unit_tipe_id', 'kode_unit', 'nama',
        'alamat', 'luas', 'harga_sewa', 'deposit', 'status', 'deskripsi',
    ];

    // Scopes
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    public function scopeDisewa($query)
    {
        return $query->where('status', 'disewa');
    }

    // Relationships
    public function pemilik()
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function tipe()
    {
        return $this->belongsTo(UnitTipe::class, 'unit_tipe_id');
    }

    public function fasilitas()
    {
        return $this->hasMany(UnitFasilitas::class);
    }

    public function foto()
    {
        return $this->hasMany(UnitFoto::class)->orderBy('urutan');
    }

    public function permohonan()
    {
        return $this->hasMany(PermohonanSewa::class);
    }

    public function kontrak()
    {
        return $this->hasMany(Kontrak::class);
    }
}
