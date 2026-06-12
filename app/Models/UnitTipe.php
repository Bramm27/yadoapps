<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitTipe extends Model
{
    public $timestamps = false;
    protected $table = 'unit_tipe';
    protected $fillable = ['nama'];

    public function units()
    {
        return $this->hasMany(Unit::class);
    }
}
