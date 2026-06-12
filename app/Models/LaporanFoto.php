<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanFoto extends Model
{
    public $timestamps = false;
    protected $table = 'laporan_foto';
    protected $fillable = ['laporan_id', 'path', 'tipe'];

    public function laporan()
    {
        return $this->belongsTo(LaporanKerusakan::class, 'laporan_id');
    }
}
