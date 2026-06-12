@extends('layouts.app')

@section('title', 'Dashboard Teknisi')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <x-card-stat label="Tugas Baru" :value="$stats['tugas_baru']" color="amber" />
    <x-card-stat label="Sedang Dikerjakan" :value="$stats['tugas_dikerjakan']" color="blue" />
    <x-card-stat label="Selesai" :value="$stats['tugas_selesai']" color="emerald" />
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Tugas Terbaru</h2>
    </div>
    @forelse($tugasTerbaru as $tugas)
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-slate-800">{{ $tugas->judul }}</p>
            <p class="text-xs text-slate-500">{{ $tugas->kontrak->unit->nama }}</p>
        </div>
        <x-badge-status :status="$tugas->status" />
    </div>
    @empty
    <div class="px-6 py-4">
        <x-empty-state title="Belum ada tugas" />
    </div>
    @endforelse
</div>
@endsection 
