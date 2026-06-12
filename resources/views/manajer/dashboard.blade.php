@extends('layouts.app')

@section('title', 'Dashboard Manajer')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-card-stat label="Total Unit" :value="$stats['total_unit']" color="indigo" />
    <x-card-stat label="Unit Tersedia" :value="$stats['unit_tersedia']" color="emerald" />
    <x-card-stat label="Kontrak Aktif" :value="$stats['kontrak_aktif']" color="blue" />
    <x-card-stat label="Permohonan Baru" :value="$stats['permohonan_baru']" color="amber" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <x-card-stat label="Tagihan Belum Bayar" :value="$stats['tagihan_belum']" color="amber" />
    <x-card-stat label="Menunggu Konfirmasi" :value="$stats['tagihan_konfirmasi']" color="blue" />
    <x-card-stat label="Laporan Kerusakan Baru" :value="$stats['kerusakan_baru']" color="red" />
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h2 class="text-base font-semibold text-slate-800 mb-2">Selamat Datang</h2>
    <p class="text-sm text-slate-500">Gunakan menu di sidebar untuk mengelola unit, permohonan, kontrak, tagihan, dan kerusakan.</p>
</div>
@endsection
