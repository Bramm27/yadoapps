<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (!auth()->check()) return;

            $role = auth()->user()->role;

            $menus = [
            'manajer' => [
                ['label' => 'Dashboard',   'route' => 'manajer.dashboard',        'icon' => 'home'],
                ['label' => 'Unit',        'route' => 'manajer.unit.index',       'icon' => 'building'],
                ['label' => 'Permohonan',  'route' => 'manajer.permohonan.index', 'icon' => 'document'],
                ['label' => 'Kontrak',     'route' => 'manajer.kontrak.index',    'icon' => 'clipboard'],
                ['label' => 'Tagihan',     'route' => 'manajer.tagihan.index',    'icon' => 'cash'],
                ['label' => 'Kerusakan',   'route' => 'manajer.kerusakan.index',  'icon' => 'wrench'],
                ['label' => 'Inspeksi',    'route' => 'manajer.inspeksi.index',   'icon' => 'search'],
                ['label' => 'Pengguna',    'route' => 'manajer.pengguna.index',   'icon' => 'users'],
                ['label' => 'Laporan',     'route' => 'manajer.laporan',          'icon' => 'chart-bar'],
            ],
            'penyewa' => [
                ['label' => 'Dashboard',   'route' => 'penyewa.dashboard',        'icon' => 'home'],
                ['label' => 'Tagihan',     'route' => 'penyewa.tagihan.index',    'icon' => 'cash'],
                ['label' => 'Kerusakan',   'route' => 'penyewa.kerusakan.index',  'icon' => 'wrench'],
                ['label' => 'Permohonan',  'route' => 'penyewa.permohonan.index', 'icon' => 'document'],
                ['label' => 'Notifikasi',  'route' => 'penyewa.notifikasi.index', 'icon' => 'bell'],
            ],
            'pemilik' => [
                ['label' => 'Dashboard',   'route' => 'pemilik.dashboard',        'icon' => 'home'],
                ['label' => 'Unit Saya',   'route' => 'pemilik.unit.index',       'icon' => 'building'],
                ['label' => 'Pendapatan',  'route' => 'pemilik.pendapatan',       'icon' => 'chart-bar'],
            ],
            'teknisi' => [
                ['label' => 'Dashboard',   'route' => 'teknisi.dashboard',        'icon' => 'home'],
                ['label' => 'Tugas Saya',  'route' => 'teknisi.tugas.index',      'icon' => 'wrench'],
            ],
            ];

            $view->with('sidebarMenu', $menus[$role] ?? []);
        });
    }
}
