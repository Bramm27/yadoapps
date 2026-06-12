@extends('layouts.app')

@section('title', 'Dashboard Penyewa')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <x-card-stat label="Kontrak Aktif" :value="$stats['kontrak_aktif']" color="emerald" />
    <x-card-stat label="Tagihan Belum Bayar" :value="$stats['tagihan_belum']" color="amber" />
    <x-card-stat label="Laporan Kerusakan" :value="$stats['kerusakan_aktif']" color="red" />
</div>

@if($kontrak)
<div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h2 class="text-base font-semibold text-slate-800 mb-3">Kontrak Aktif</h2>
    <div class="grid grid-cols-2 gap-4 text-sm">
        <div>
            <p class="text-slate-500">Unit</p>
            <p class="font-medium text-slate-800">{{ $kontrak->unit->nama }}</p>
        </div>
        <div>
            <p class="text-slate-500">Periode</p>
            <p class="font-medium text-slate-800">
                {{ $kontrak->tanggal_mulai->format('d M Y') }} — {{ $kontrak->tanggal_selesai->format('d M Y') }}
            </p>
        </div>
        <div>
            <p class="text-slate-500">Harga Sewa</p>
            <p class="font-medium text-slate-800">Rp {{ number_format($kontrak->harga_sewa_kontrak, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-slate-500">Status</p>
            <x-badge-status :status="$kontrak->status" />
        </div>
    </div>
</div>
@else
<div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <x-empty-state title="Belum ada kontrak aktif" description="Ajukan permohonan sewa untuk memulai." />
</div>
@endif
@endsection
