@extends('layouts.app')

@section('title', 'Ajukan Permohonan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-6">Form Permohonan Sewa</h2>

        <form method="POST" action="{{ route('penyewa.permohonan.store') }}" enctype="multipart/form-data">
            @csrf
            <x-form.select name="unit_id" label="Pilih Unit" :required="true"
                :options="$units->mapWithKeys(fn($u) => [$u->id => $u->nama . ' — Rp ' . number_format($u->harga_sewa, 0, ',', '.') . '/bln'])->toArray()" />
            <x-form.file-upload name="dokumen_ktp" label="Upload KTP" accept=".jpg,.jpeg,.png,.pdf" :required="true" />
            <x-form.textarea name="catatan" label="Catatan (opsional)" />

            <div class="flex gap-3 mt-2">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Kirim Permohonan
                </button>
                <a href="{{ route('penyewa.permohonan.index') }}"
                    class="px-6 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
