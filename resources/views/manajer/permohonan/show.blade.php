@extends('layouts.app')

@section('title', 'Detail Permohonan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-base font-semibold text-slate-800">Detail Permohonan</h2>
            <x-badge-status :status="$permohonan->status" />
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div>
                <p class="text-slate-500">Penyewa</p>
                <p class="font-medium">{{ $permohonan->penyewa->name }}</p>
                <p class="text-xs text-slate-400">{{ $permohonan->penyewa->email }}</p>
            </div>
            <div>
                <p class="text-slate-500">Unit</p>
                <p class="font-medium">{{ $permohonan->unit->nama ?? 'Unit dihapus' }}</p>
                <p class="text-xs text-slate-400">{{ $permohonan->unit->kode_unit ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-500">Tanggal Pengajuan</p>
                <p class="font-medium">{{ $permohonan->created_at->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-slate-500">Harga Sewa</p>
                <p class="font-medium">Rp {{ $permohonan->unit ? number_format($permohonan->unit->harga_sewa, 0, ',', '.') : '-' }}</p>
            </div>
        </div>

        @if($permohonan->catatan)
        <div class="mb-4 text-sm">
            <p class="text-slate-500 mb-1">Catatan Penyewa</p>
            <p class="text-slate-700 bg-slate-50 rounded-lg p-3">{{ $permohonan->catatan }}</p>
        </div>
        @endif

        {{-- Dokumen KTP --}}
        <div class="mb-6 text-sm">
            <p class="text-slate-500 mb-2">Dokumen KTP</p>
            <a href="{{ Storage::url($permohonan->dokumen_ktp) }}" target="_blank"
               class="inline-flex items-center gap-2 px-3 py-2 bg-indigo-50 text-indigo-600 rounded-lg text-xs hover:bg-indigo-100">
                Lihat Dokumen KTP
            </a>
        </div>

        @if($permohonan->alasan_tolak)
        <div class="mb-4 text-sm">
            <p class="text-slate-500 mb-1">Alasan Ditolak</p>
            <p class="text-red-600 bg-red-50 rounded-lg p-3">{{ $permohonan->alasan_tolak }}</p>
        </div>
        @endif

        {{-- Aksi --}}
        @if($permohonan->status === 'pending')
        <div class="flex gap-3 mt-4 pt-4 border-t border-slate-100">
            <form method="POST" action="{{ route('manajer.permohonan.setujui', $permohonan) }}">
                @csrf @method('PATCH')
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700 transition">
                    Setujui
                </button>
            </form>

            <div x-data="{ open: false }">
                <button @click="open = true" class="px-4 py-2 bg-red-100 text-red-600 text-sm rounded-lg hover:bg-red-200 transition">
                    Tolak
                </button>
                <div x-show="open" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50" x-transition>
                    <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-xl">
                        <h3 class="text-base font-semibold mb-4">Alasan Penolakan</h3>
                        <form method="POST" action="{{ route('manajer.permohonan.tolak', $permohonan) }}">
                            @csrf @method('PATCH')
                            <textarea name="alasan_tolak" rows="3" required
                                class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 mb-4"
                                placeholder="Tulis alasan penolakan..."></textarea>
                            <div class="flex gap-3">
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700">Konfirmasi Tolak</button>
                                <button type="button" @click="open = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($permohonan->status === 'diverifikasi')
        <div class="mt-4 pt-4 border-t border-slate-100" x-data="{ open: false }">
            <button @click="open = true" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition">
                Buat Kontrak
            </button>
            <div x-show="open" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50" x-transition>
                <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-xl">
                    <h3 class="text-base font-semibold mb-4">Buat Kontrak</h3>
                    <form method="POST" action="{{ route('manajer.kontrak.store') }}">
                        @csrf
                        <input type="hidden" name="permohonan_id" value="{{ $permohonan->id }}">
                        <x-form.input name="tanggal_mulai" label="Tanggal Mulai" type="date" :required="true" />
                        <x-form.input name="tanggal_selesai" label="Tanggal Selesai" type="date" :required="true" />
                        <x-form.input name="harga_sewa_kontrak" label="Harga Sewa (Rp)" type="number"
                            :value="$permohonan->unit->harga_sewa"
                            readonly
                            class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-500 cursor-not-allowed" />

                        <x-form.input name="jumlah_deposit" label="Deposit (Rp)" type="number"
                            :value="$permohonan->unit->deposit"
                            readonly
                            class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-500 cursor-not-allowed" />
                        <div class="flex gap-3 mt-2">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">Simpan</button>
                            <button type="button" @click="open = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('manajer.permohonan.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
        </div>
    </div>
</div>
@endsection
