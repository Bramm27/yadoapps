@extends('layouts.app')

@section('title', 'Detail Kerusakan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-base font-semibold text-slate-800">{{ $laporan->judul }}</h2>
            <x-badge-status :status="$laporan->status" />
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><p class="text-slate-500">Unit</p><p class="font-medium">{{ $laporan->kontrak->unit->nama }}</p></div>
            <div><p class="text-slate-500">Urgensi</p><x-badge-status :status="$laporan->urgensi" /></div>
            <div><p class="text-slate-500">Teknisi</p><p class="font-medium">{{ $laporan->teknisi->name ?? 'Belum ditugaskan' }}</p></div>
            <div><p class="text-slate-500">Dilaporkan</p><p class="font-medium">{{ $laporan->created_at->format('d M Y') }}</p></div>
        </div>

        <div class="mb-4 text-sm">
            <p class="text-slate-500 mb-1">Deskripsi</p>
            <p class="text-slate-700 bg-slate-50 rounded-lg p-3">{{ $laporan->deskripsi }}</p>
        </div>

        @if($laporan->catatan_teknisi)
        <div class="mb-4 text-sm">
            <p class="text-slate-500 mb-1">Catatan Teknisi</p>
            <p class="text-slate-700 bg-slate-50 rounded-lg p-3">{{ $laporan->catatan_teknisi }}</p>
        </div>
        @endif

        @if($laporan->foto->count())
        <div class="mb-4">
            {{-- Foto Sebelum --}}
            @php $fotoSebelum = $laporan->foto->where('tipe', 'sebelum'); @endphp
            @if($fotoSebelum->count())
            <div class="mb-3">
                <p class="text-sm text-slate-500 mb-2">Foto Kerusakan (Sebelum)</p>
                <div class="flex gap-2 flex-wrap">
                    @foreach($fotoSebelum as $foto)
                    <a href="{{ Storage::url($foto->path) }}" target="_blank">
                        <img src="{{ Storage::url($foto->path) }}"
                            class="w-24 h-24 object-cover rounded-lg border border-slate-200 hover:opacity-80 transition">
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Foto Sesudah --}}
            @php $fotoSesudah = $laporan->foto->where('tipe', 'sesudah'); @endphp
            @if($fotoSesudah->count())
            <div>
                <p class="text-sm text-slate-500 mb-2">Foto Perbaikan (Sesudah)</p>
                <div class="flex gap-2 flex-wrap">
                    @foreach($fotoSesudah as $foto)
                    <a href="{{ Storage::url($foto->path) }}" target="_blank">
                        <img src="{{ Storage::url($foto->path) }}"
                            class="w-24 h-24 object-cover rounded-lg border border-emerald-200 hover:opacity-80 transition">
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endif

        @if($laporan->status === 'selesai' && !$laporan->konfirmasi_penyewa)
        <div class="border-t border-slate-100 pt-4">
            <form method="POST" action="{{ route('penyewa.kerusakan.konfirmasi', $laporan) }}">
                @csrf @method('PATCH')
                <button type="submit"
                    class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700 transition">
                    Konfirmasi Selesai
                </button>
            </form>
        </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('penyewa.kerusakan.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
        </div>
    </div>
</div>
@endsection
