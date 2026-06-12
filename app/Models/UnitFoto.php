<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitFoto extends Model
{
    public $timestamps = false;
    protected $table = 'unit_foto';
    protected $fillable = ['unit_id', 'path', 'urutan'];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
