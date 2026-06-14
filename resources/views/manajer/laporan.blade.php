@extends('layouts.app')
@section('title', 'Laporan')
@section('content')

{{-- Stats Row 1 --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
    <x-card-stat label="Total Pendapatan" :value="'Rp ' . number_format($stats['total_pendapatan'], 0, ',', '.')" color="emerald" />
    <x-card-stat label="Total Denda" :value="'Rp ' . number_format($stats['total_denda'], 0, ',', '.')" color="red" />
    <x-card-stat label="Kontrak Aktif" :value="$stats['kontrak_aktif']" color="indigo" />
    <x-card-stat label="Unit Tersedia" :value="$stats['unit_tersedia']" color="amber" />
</div>

{{-- Stats Row 2 --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-card-stat label="Total Kontrak" :value="$stats['total_kontrak']" color="blue" />
    <x-card-stat label="Kontrak Selesai" :value="$stats['kontrak_selesai']" color="blue" />
    <x-card-stat label="Menunggu Konfirmasi" :value="$stats['tagihan_pending']" color="amber" />
    <x-card-stat label="Tagihan Terlambat" :value="$stats['tagihan_terlambat']" color="red" />
</div>

{{-- Rekap Bulanan --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Rekap Pendapatan 6 Bulan Terakhir</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Periode</th>
                    <th class="px-6 py-3 text-center">Jumlah Tagihan</th>
                    <th class="px-6 py-3 text-right">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rekapBulanan as $r)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $r->bulan)->locale('id')->isoFormat('MMMM Y') }}
                    </td>
                    <td class="px-6 py-3 text-center text-slate-600">{{ $r->jumlah_tagihan }}</td>
                    <td class="px-6 py-3 text-right font-medium text-emerald-600">
                        Rp {{ number_format($r->total, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-6 py-4">
                    <x-empty-state title="Belum ada data pendapatan" />
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pembayaran Terbaru --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Pembayaran Terkonfirmasi Terbaru</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Penyewa</th>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-left">Periode</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($tagihan_lunas as $t)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $t->kontrak->penyewa->name }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $t->kontrak->unit->nama }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $t->periode_bulan->format('F Y') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$t->status" /></td>
                    <td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-4">
                    <x-empty-state title="Belum ada pembayaran terkonfirmasi" />
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
