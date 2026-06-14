@extends('layouts.app')

@section('title', 'Detail Tagihan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-base font-semibold text-slate-800">Detail Tagihan</h2>
            <x-badge-status :status="$tagihan->status" />
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><p class="text-slate-500">Penyewa</p><p class="font-medium">{{ $tagihan->kontrak->penyewa->name }}</p></div>
            <div><p class="text-slate-500">Unit</p><p class="font-medium">{{ $tagihan->kontrak->unit->nama }}</p></div>
            <div><p class="text-slate-500">Periode</p><p class="font-medium">{{ $tagihan->periode_bulan->format('F Y') }}</p></div>
            <div><p class="text-slate-500">Jatuh Tempo</p><p class="font-medium">{{ $tagihan->jatuh_tempo->format('d M Y') }}</p></div>
            <div><p class="text-slate-500">Harga Sewa</p><p class="font-medium">Rp {{ number_format($tagihan->jumlah_sewa, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Listrik</p><p class="font-medium">Rp {{ number_format($tagihan->jumlah_listrik, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Air</p><p class="font-medium">Rp {{ number_format($tagihan->jumlah_air, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Total</p><p class="font-bold text-indigo-600">Rp {{ number_format($tagihan->total, 0, ',', '.') }}</p></div>
        </div>

        {{-- Bukti Pembayaran --}}
        @if($tagihan->pembayaran->count())
        <div class="border-t border-slate-100 pt-4 mb-4">
            <p class="text-sm font-medium text-slate-700 mb-3">Bukti Pembayaran</p>
            @foreach($tagihan->pembayaran as $p)
            <div class="bg-slate-50 rounded-lg p-3 text-sm mb-2">
                <div class="grid grid-cols-2 gap-2">
                    <div><p class="text-slate-500">Jumlah Dibayar</p><p class="font-medium">Rp {{ number_format($p->jumlah_dibayar, 0, ',', '.') }}</p></div>
                    <div><p class="text-slate-500">Metode</p><p class="font-medium capitalize">{{ $p->metode }}</p></div>
                    <div><p class="text-slate-500">Tanggal Bayar</p><p class="font-medium">{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y H:i') }}</p></div>
                    @if($p->denda_dikenakan > 0)
                    <div><p class="text-slate-500">Denda</p><p class="font-medium text-red-600">Rp {{ number_format($p->denda_dikenakan, 0, ',', '.') }}</p></div>
                    @endif
                </div>
                @if($p->bukti_transfer)
                <a href="{{ Storage::url($p->bukti_transfer) }}" target="_blank"
                   class="inline-flex items-center gap-1 mt-2 text-xs text-indigo-600 hover:underline">
                    Lihat Bukti Transfer
                </a>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Konfirmasi --}}
        @if($tagihan->status === 'menunggu_konfirmasi')
        <form method="POST" action="{{ route('manajer.tagihan.konfirmasi', $tagihan) }}">
            @csrf
            <button type="submit"
                class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700 transition">
                Konfirmasi Pembayaran
            </button>
        </form>
        @endif
        {{-- Tombol Edit Listrik & Air --}}
        @if(in_array($tagihan->status, ['belum_bayar', 'menunggu_konfirmasi']))
        <div class="mb-4">
            <a href="{{ route('manajer.tagihan.edit', $tagihan) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 text-slate-700
                    text-sm rounded-lg hover:bg-slate-200 transition">
                Edit Listrik & Air
            </a>
        </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('manajer.tagihan.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
        </div>
    </div>
</div>
@endsection
