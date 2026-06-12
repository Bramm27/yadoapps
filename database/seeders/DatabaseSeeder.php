<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UnitTipe;
use App\Models\Unit;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users per role
        User::create([
            'name'     => 'Pemilik Satu',
            'email'    => 'pemilik@griya.test',
            'password' => Hash::make('password'),
            'role'     => 'pemilik',
            'phone'    => '081200000001',
            'is_active'=> 1,
        ]);

        User::create([
            'name'     => 'Manajer Satu',
            'email'    => 'manajer@griya.test',
            'password' => Hash::make('password'),
            'role'     => 'manajer',
            'phone'    => '081200000002',
            'is_active'=> 1,
        ]);

        User::create([
            'name'     => 'Penyewa Satu',
            'email'    => 'penyewa@griya.test',
            'password' => Hash::make('password'),
            'role'     => 'penyewa',
            'phone'    => '081200000003',
            'is_active'=> 1,
        ]);

        User::create([
            'name'     => 'Teknisi Satu',
            'email'    => 'teknisi@griya.test',
            'password' => Hash::make('password'),
            'role'     => 'teknisi',
            'phone'    => '081200000004',
            'is_active'=> 1,
        ]);

        // Unit Tipe
        UnitTipe::insert([
            ['nama' => 'kontrakan'],
            ['nama' => 'kos'],
            ['nama' => 'ruko'],
        ]);

        // Sample Units
        $pemilik = User::where('role', 'pemilik')->first();

        Unit::create([
            'pemilik_id'   => $pemilik->id,
            'unit_tipe_id' => 1,
            'kode_unit'    => 'GRP-A01',
            'nama'         => 'Kontrakan A1',
            'alamat'       => 'Jl. Raya Darmo No. 1, Surabaya',
            'luas'         => 36.00,
            'harga_sewa'   => 1500000,
            'deposit'      => 1500000,
            'status'       => 'tersedia',
            'deskripsi'    => 'Kontrakan nyaman di pusat kota.',
        ]);

        Unit::create([
            'pemilik_id'   => $pemilik->id,
            'unit_tipe_id' => 2,
            'kode_unit'    => 'GRP-B01',
            'nama'         => 'Kos B1',
            'alamat'       => 'Jl. Gubeng No. 5, Surabaya',
            'luas'         => 18.00,
            'harga_sewa'   => 800000,
            'deposit'      => 800000,
            'status'       => 'tersedia',
            'deskripsi'    => 'Kos dekat kampus.',
        ]);
    }
}
