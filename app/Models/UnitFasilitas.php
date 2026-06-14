<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitFasilitas extends Model
{
    protected $table = 'unit_fasilitas';

    public $timestamps = false;
    protected $fillable = ['unit_id', 'nama'];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
