@extends('layouts.app')
@section('title', 'Detail Inspeksi')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-base font-semibold text-slate-800">Detail Inspeksi</h2>
            <x-badge-status :status="$inspeksi->kondisi" />
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><p class="text-slate-500">Unit</p><p class="font-medium">{{ $inspeksi->unit->nama }}</p></div>
            <div><p class="text-slate-500">Tanggal</p><p class="font-medium">{{ $inspeksi->tanggal_inspeksi->format('d M Y') }}</p></div>
            <div><p class="text-slate-500">Manajer</p><p class="font-medium">{{ $inspeksi->manajer->name }}</p></div>
            <div><p class="text-slate-500">Teknisi</p><p class="font-medium">{{ $inspeksi->teknisi->name ?? '-' }}</p></div>
            @if($inspeksi->kontrak)
            <div><p class="text-slate-500">Kontrak</p><p class="font-medium">{{ $inspeksi->kontrak->nomor_kontrak }}</p></div>
            <div><p class="text-slate-500">Penyewa</p><p class="font-medium">{{ $inspeksi->kontrak->penyewa->name }}</p></div>
            @endif
            <div><p class="text-slate-500">Biaya Perbaikan</p><p class="font-medium">Rp {{ number_format($inspeksi->biaya_perbaikan, 0, ',', '.') }}</p></div>
        </div>

        @if($inspeksi->catatan)
        <div class="text-sm mb-4">
            <p class="text-slate-500 mb-1">Catatan</p>
            <p class="text-slate-700 bg-slate-50 rounded-lg p-3">{{ $inspeksi->catatan }}</p>
        </div>
        @endif

        {{-- Preview / Hasil Kalkulasi Deposit --}}
        @if($previewDeposit)
        <div class="mb-4 rounded-xl border text-sm
                    {{ $inspeksi->kontrak && $inspeksi->kontrak->status === 'selesai'
                        ? 'border-slate-200 bg-slate-50'
                        : 'border-amber-200 bg-amber-50' }}">
            <div class="px-4 py-3 border-b border-inherit flex items-center justify-between">
                <p class="font-semibold text-slate-800">
                    {{ $inspeksi->kontrak && $inspeksi->kontrak->status === 'selesai' ? 'Hasil Deposit' : 'Preview Kalkulasi Deposit' }}
                </p>
                @if($inspeksi->kontrak && $inspeksi->kontrak->status !== 'selesai')
                    <span class="text-xs text-amber-600 font-medium">Kontrak belum diselesaikan</span>
                @else
                    <x-badge-status :status="$inspeksi->kontrak->deposit_status" />
                @endif
            </div>
            <div class="px-4 py-3 grid grid-cols-2 gap-3">
                <div>
                    <p class="text-slate-500">Deposit Awal</p>
                    <p class="font-medium">Rp {{ number_format($previewDeposit['deposit_awal'], 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Biaya Perbaikan</p>
                    <p class="font-medium text-red-600">- Rp {{ number_format($previewDeposit['biaya_perbaikan'], 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Potongan</p>
                    <p class="font-medium text-red-600">Rp {{ number_format($previewDeposit['potongan'], 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Kembalian ke Penyewa</p>
                    <p class="font-semibold text-emerald-600 text-base">Rp {{ number_format($previewDeposit['kembalian'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        @endif

        <div class="flex gap-3 mt-4">
            @if($inspeksi->kontrak && $inspeksi->kontrak->status !== 'selesai')
            <a href="{{ route('manajer.inspeksi.edit', $inspeksi) }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition">Edit</a>
            @endif
            <a href="{{ route('manajer.inspeksi.index') }}"
               class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">Kembali</a>
        </div>
    </div>
</div>
@endsection
