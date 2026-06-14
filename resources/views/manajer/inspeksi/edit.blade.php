@extends('layouts.app')

@section('title', 'Edit Inspeksi')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-6">Edit Inspeksi</h2>

        <form method="POST" action="{{ route('manajer.inspeksi.update', $inspeksi) }}">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <x-form.select name="unit_id" label="Unit" :required="true"
                    :options="$units->pluck('nama', 'id')->toArray()" :selected="$inspeksi->unit_id" />
                {{-- BARU --}}
            @if($inspeksi->kontrak_id)
                <input type="hidden" name="kontrak_id" value="{{ $inspeksi->kontrak_id }}">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kontrak</label>c
                    <div class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-500">
                        {{ $inspeksi->kontrak->unit->nama }} - {{ $inspeksi->kontrak->penyewa->name }}
                    </div>
                </div>
            @else
                <x-form.select name="kontrak_id" label="Kontrak (opsional)"
                    :options="$kontrak->mapWithKeys(fn($k) => [$k->id => $k->unit->nama . ' - ' . $k->penyewa->name])->toArray()"
                    :selected="$inspeksi->kontrak_id" placeholder="Pilih kontrak..." />
            @endif
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="tanggal_inspeksi" label="Tanggal Inspeksi" type="date"
                    :value="$inspeksi->tanggal_inspeksi->format('Y-m-d')" :required="true" />
                <x-form.select name="teknisi_id" label="Teknisi (opsional)"
                    :options="$teknisi->pluck('name', 'id')->toArray()"
                    :selected="$inspeksi->teknisi_id" placeholder="Pilih teknisi..." />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-form.select name="kondisi" label="Kondisi" :required="true"
                    :options="['baik' => 'Baik', 'perlu_perbaikan' => 'Perlu Perbaikan', 'rusak_berat' => 'Rusak Berat']"
                    :selected="$inspeksi->kondisi" />
                <x-form.input name="biaya_perbaikan" label="Biaya Perbaikan (Rp)" type="number"
                    :value="$inspeksi->biaya_perbaikan" />
            </div>
            <x-form.textarea name="catatan" label="Catatan" :value="$inspeksi->catatan" />

            <div class="flex gap-3 mt-2">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Update
                </button>
                <a href="{{ route('manajer.inspeksi.index') }}"
                    class="px-6 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
