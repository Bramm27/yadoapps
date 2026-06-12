@extends('layouts.app')

@section('title', 'Tambah Unit')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-6">Form Tambah Unit</h2>

        <form method="POST" action="{{ route('manajer.unit.store') }}">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <x-form.input name="kode_unit" label="Kode Unit" placeholder="GRP-A01" :required="true" />
                <x-form.input name="nama" label="Nama Unit" :required="true" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <x-form.select name="pemilik_id" label="Pemilik" :required="true"
                    :options="$pemilik->pluck('name', 'id')->toArray()" />
                <x-form.select name="unit_tipe_id" label="Tipe Unit" :required="true"
                    :options="$tipes->pluck('nama', 'id')->toArray()" />
            </div>

            <x-form.textarea name="alamat" label="Alamat" :required="true" />

            <div class="grid grid-cols-3 gap-4">
                <x-form.input name="luas" label="Luas (m²)" type="number" step="0.01" :required="true" />
                <x-form.input name="harga_sewa" label="Harga Sewa (Rp)" type="number" :required="true" />
                <x-form.input name="deposit" label="Deposit (Rp)" type="number" :required="true" />
            </div>

            <x-form.textarea name="deskripsi" label="Deskripsi" />

            <div class="flex gap-3 mt-2">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Simpan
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
