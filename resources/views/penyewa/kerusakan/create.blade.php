@extends('layouts.app')
@section('title', 'Lapor Kerusakan')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-2">Form Laporan Kerusakan</h2>

        <form method="POST" action="{{ route('penyewa.kerusakan.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Pilih kontrak: tampil dropdown jika >1, hidden jika hanya 1 --}}
            @if($kontrakList->count() > 1)
                <x-form.select
                    name="kontrak_id"
                    label="Pilih Unit"
                    :required="true"
                    :options="$kontrakList->mapWithKeys(fn($k) => [$k->id => $k->unit->nama . ' (' . $k->nomor_kontrak . ')'])->toArray()"
                    placeholder="Pilih unit yang ingin dilaporkan..."
                />
            @else
                <input type="hidden" name="kontrak_id" value="{{ $kontrak->id }}">
                <p class="text-sm text-slate-500 mb-4">
                    Unit: <span class="font-medium text-slate-700">{{ $kontrak->unit->nama }}</span>
                </p>
            @endif

            <x-form.input name="judul" label="Judul Kerusakan" :required="true" />
            <x-form.textarea name="deskripsi" label="Deskripsi" :required="true" rows="4" />
            <x-form.select name="urgensi" label="Tingkat Urgensi" :required="true"
                :options="['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'darurat' => 'Darurat']" />
            <x-form.file-upload name="foto[]" label="Foto Kerusakan (opsional)" accept=".jpg,.jpeg,.png" />

            <div class="flex gap-3 mt-2">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Kirim Laporan
                </button>
                <a href="{{ route('penyewa.kerusakan.index') }}"
                    class="px-6 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
