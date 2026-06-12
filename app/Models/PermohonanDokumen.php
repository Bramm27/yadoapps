<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermohonanDokumen extends Model
{
    public $timestamps = false;
    protected $table = 'permohonan_dokumen';
    protected $fillable = ['permohonan_id', 'nama_dokumen', 'path'];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanSewa::class, 'permohonan_id');
    }
}
