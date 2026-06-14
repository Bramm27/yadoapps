@extends('layouts.app')

@section('title', 'Detail Kontrak')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-base font-semibold text-slate-800">{{ $kontrak->nomor_kontrak }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Dibuat {{ $kontrak->created_at->format('d M Y') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <x-badge-status :status="$kontrak->status" />
                {{-- Tombol Download PDF --}}
                <a href="{{ route('manajer.kontrak.pdf', $kontrak) }}"
                target="_blank"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium
                        bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h4a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    </svg>
                    Download PDF
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><p class="text-slate-500">Penyewa</p><p class="font-medium">{{ $kontrak->penyewa->name }}</p></div>
            <div><p class="text-slate-500">Unit</p><p class="font-medium">{{ $kontrak->unit->nama }}</p></div>
            <div><p class="text-slate-500">Tanggal Mulai</p><p class="font-medium">{{ $kontrak->tanggal_mulai->format('d M Y') }}</p></div>
            <div><p class="text-slate-500">Tanggal Selesai</p><p class="font-medium">{{ $kontrak->tanggal_selesai->format('d M Y') }}</p></div>
            <div><p class="text-slate-500">Harga Sewa</p><p class="font-medium">Rp {{ number_format($kontrak->harga_sewa_kontrak, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Deposit</p><p class="font-medium">Rp {{ number_format($kontrak->jumlah_deposit, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Status Deposit</p><x-badge-status :status="$kontrak->deposit_status" /></div>
            <div><p class="text-slate-500">Manajer</p><p class="font-medium">{{ $kontrak->manajer->name }}</p></div>
        </div>

        <a href="{{ route('manajer.kontrak.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
    </div>

    {{-- Tagihan --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="text-sm font-semibold text-slate-800">Riwayat Tagihan</h3>
        </div>
        @forelse($kontrak->tagihan as $t)
        <div class="px-6 py-3 border-b border-slate-100 flex items-center justify-between text-sm">
            <div>
                <p class="font-medium">{{ $t->periode_bulan->format('F Y') }}</p>
                <p class="text-xs text-slate-500">Jatuh tempo: {{ $t->jatuh_tempo->format('d M Y') }}</p>
            </div>
            <div class="text-right">
                <p class="font-medium">Rp {{ number_format($t->total, 0, ',', '.') }}</p>
                <x-badge-status :status="$t->status" />
            </div>
        </div>
        @empty
        <div class="px-6 py-4"><x-empty-state title="Belum ada tagihan" /></div>
        @endforelse
    </div>
</div>
@endsection
