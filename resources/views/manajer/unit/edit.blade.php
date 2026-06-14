@extends('layouts.app')

@section('title', 'Edit Unit')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-6">Edit Unit — {{ $unit->kode_unit }}</h2>

        <form method="POST" action="{{ route('manajer.unit.update', $unit) }}">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Unit</label>
                    <div class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-500">
                        {{ $unit->kode_unit }}
                    </div>
                </div>
                <x-form.input name="nama" label="Nama Unit" :value="$unit->nama" :required="true" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <x-form.select name="pemilik_id" label="Pemilik" :required="true"
                    :options="$pemilik->pluck('name', 'id')->toArray()" :selected="$unit->pemilik_id" />
                <x-form.select name="unit_tipe_id" label="Tipe Unit" :required="true"
                    :options="$tipes->pluck('nama', 'id')->toArray()" :selected="$unit->unit_tipe_id" />
            </div>

            <x-form.textarea name="alamat" label="Alamat" :value="$unit->alamat" :required="true" />

            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="luas" label="Luas (m²)" type="number" step="0.01" :value="$unit->luas" :required="true" />
                <x-form.input name="harga_sewa" label="Harga Sewa (Rp)" type="number" :value="$unit->harga_sewa" :required="true" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="deposit" label="Deposit (Rp)" type="number" :value="$unit->deposit" :required="true" />
                <x-form.select name="status" label="Status" :required="true"
                    :options="['tersedia' => 'Tersedia', 'disewa' => 'Disewa', 'perawatan' => 'Perawatan']"
                    :selected="$unit->status" />
            </div>

            <x-form.textarea name="deskripsi" label="Deskripsi" :value="$unit->deskripsi" />

            <div class="flex gap-3 mt-2">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Update
                </button>
                <a href="{{ route('manajer.unit.index') }}"
                    class="px-6 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
