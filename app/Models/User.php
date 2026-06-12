<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password',
        'phone', 'role', 'avatar', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    // Role helpers
    public function isPemilik(): bool  { return $this->role === 'pemilik'; }
    public function isManajer(): bool  { return $this->role === 'manajer'; }
    public function isPenyewa(): bool  { return $this->role === 'penyewa'; }
    public function isTeknisi(): bool  { return $this->role === 'teknisi'; }

    // Relationships
    public function units()
    {
        return $this->hasMany(Unit::class, 'pemilik_id');
    }

    public function permohonan()
    {
        return $this->hasMany(PermohonanSewa::class, 'penyewa_id');
    }

    public function kontrakSebagaiPenyewa()
    {
        return $this->hasMany(Kontrak::class, 'penyewa_id');
    }

    public function kontrakSebagaiManajer()
    {
        return $this->hasMany(Kontrak::class, 'manajer_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function tugasKerusakan()
    {
        return $this->hasMany(LaporanKerusakan::class, 'teknisi_id');
    }
}
