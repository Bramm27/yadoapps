@extends('layouts.app')
@section('title', 'Edit Tagihan')
@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-1">Edit Tagihan</h2>
        <p class="text-sm text-slate-500 mb-6">
            {{ $tagihan->kontrak->penyewa->name }} —
            {{ $tagihan->kontrak->unit->nama }} —
            {{ $tagihan->periode_bulan->locale('id')->isoFormat('MMMM Y') }}
        </p>

        <form method="POST" action="{{ route('manajer.tagihan.update', $tagihan) }}">
            @csrf @method('PATCH')

            {{-- Readonly --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Harga Sewa</label>
                <div class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-slate-50 text-slate-500">
                    Rp {{ number_format($tagihan->jumlah_sewa, 0, ',', '.') }}
                </div>
            </div>

            <x-form.input name="jumlah_listrik" label="Biaya Listrik (Rp)" type="number"
                :value="$tagihan->jumlah_listrik" :required="true" />
            <x-form.input name="jumlah_air" label="Biaya Air (Rp)" type="number"
                :value="$tagihan->jumlah_air" :required="true" />
            <x-form.input name="jatuh_tempo" label="Jatuh Tempo" type="date"
                :value="$tagihan->jatuh_tempo->format('Y-m-d')" :required="true" />

            {{-- Preview Total --}}
            <div class="mb-4 p-3 bg-indigo-50 rounded-lg text-sm"
                 x-data="{
                     sewa: {{ $tagihan->jumlah_sewa }},
                     listrik: {{ $tagihan->jumlah_listrik }},
                     air: {{ $tagihan->jumlah_air }},
                     get total() { return this.sewa + this.listrik + this.air }
                 }"
                 x-init="
                     $watch('$el.querySelector([name=jumlah_listrik]).value', v => listrik = Number(v));
                     $watch('$el.querySelector([name=jumlah_air]).value', v => air = Number(v));
                 ">
                <p class="text-slate-500">Preview Total</p>
                <p class="font-bold text-indigo-600 text-base"
                   x-text="'Rp ' + total.toLocaleString('id-ID')">
                    Rp {{ number_format($tagihan->total, 0, ',', '.') }}
                </p>
            </div>

            <div class="flex gap-3 mt-2">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Simpan
                </button>
                <a href="{{ route('manajer.tagihan.show', $tagihan) }}"
                    class="px-6 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
