@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-base font-semibold text-slate-800">{{ $laporan->judul }}</h2>
            <x-badge-status :status="$laporan->status" />
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><p class="text-slate-500">Unit</p><p class="font-medium">{{ $laporan->kontrak->unit->nama }}</p></div>
            <div><p class="text-slate-500">Penyewa</p><p class="font-medium">{{ $laporan->kontrak->penyewa->name }}</p></div>
            <div><p class="text-slate-500">Alamat</p><p class="font-medium">{{ $laporan->kontrak->unit->alamat }}</p></div>
            <div><p class="text-slate-500">Urgensi</p><x-badge-status :status="$laporan->urgensi" /></div>
            <div><p class="text-slate-500">Dilaporkan</p><p class="font-medium">{{ $laporan->created_at->format('d M Y') }}</p></div>
            @if($laporan->tanggal_selesai)
            <div><p class="text-slate-500">Selesai</p><p class="font-medium">{{ $laporan->tanggal_selesai->format('d M Y') }}</p></div>
            @endif
        </div>

        <div class="mb-4 text-sm">
            <p class="text-slate-500 mb-1">Deskripsi</p>
            <p class="text-slate-700 bg-slate-50 rounded-lg p-3">{{ $laporan->deskripsi }}</p>
        </div>

        {{-- Foto Sebelum --}}
        @php $fotoSebelum = $laporan->foto->where('tipe', 'sebelum'); @endphp
        @if($fotoSebelum->count())
        <div class="mb-4">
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
        <div class="mb-4">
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

        {{-- Form Selesaikan --}}
        @if(in_array($laporan->status, ['ditugaskan', 'dikerjakan']))
        <div class="border-t border-slate-100 pt-4 mt-4" x-data="{ open: false }">
            <button @click="open = true"
                class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700 transition">
                Tandai Selesai
            </button>

            <div x-show="open" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50" x-transition>
                <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-xl">
                    <h3 class="text-base font-semibold mb-4">Laporan Penyelesaian</h3>
                    <form method="POST" action="{{ route('teknisi.tugas.selesai', $laporan) }}" enctype="multipart/form-data">
                        @csrf @method('PATCH')
                        <x-form.textarea name="catatan_teknisi" label="Catatan Pekerjaan" :required="true" rows="3" />
                        <x-form.input name="biaya_perbaikan" label="Biaya Perbaikan (Rp)" type="number" value="0" />
                        <x-form.file-upload name="foto[]" label="Foto Sesudah (opsional)" accept=".jpg,.jpeg,.png" />
                        <div class="flex gap-3 mt-2">
                            <button type="submit" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">Simpan</button>
                            <button type="button" @click="open = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        @if($laporan->catatan_teknisi)
        <div class="mt-4 text-sm">
            <p class="text-slate-500 mb-1">Catatan Teknisi</p>
            <p class="text-slate-700 bg-slate-50 rounded-lg p-3">{{ $laporan->catatan_teknisi }}</p>
        </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('teknisi.tugas.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
        </div>
    </div>
</div>
@endsection
