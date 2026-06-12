@extends('layouts.app')

@section('title', 'Detail Tagihan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-base font-semibold text-slate-800">Tagihan {{ $tagihan->periode_bulan->format('F Y') }}</h2>
            <x-badge-status :status="$tagihan->status" />
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><p class="text-slate-500">Unit</p><p class="font-medium">{{ $tagihan->kontrak->unit->nama }}</p></div>
            <div><p class="text-slate-500">Jatuh Tempo</p><p class="font-medium">{{ $tagihan->jatuh_tempo->format('d M Y') }}</p></div>
            <div><p class="text-slate-500">Harga Sewa</p><p class="font-medium">Rp {{ number_format($tagihan->jumlah_sewa, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Listrik</p><p class="font-medium">Rp {{ number_format($tagihan->jumlah_listrik, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Air</p><p class="font-medium">Rp {{ number_format($tagihan->jumlah_air, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Total</p><p class="font-bold text-indigo-600">Rp {{ number_format($tagihan->total, 0, ',', '.') }}</p></div>
        </div>

        {{-- Form Bayar --}}
        @if($tagihan->status === 'belum_bayar')
        <div class="border-t border-slate-100 pt-4" x-data="{ open: false }">
            <button @click="open = true"
                class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition">
                Bayar Sekarang
            </button>

            <div x-show="open" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50" x-transition>
                <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-xl">
                    <h3 class="text-base font-semibold mb-4">Form Pembayaran</h3>
                    <form method="POST" action="{{ route('penyewa.tagihan.bayar', $tagihan) }}" enctype="multipart/form-data">
                        @csrf
                        <x-form.input name="jumlah_dibayar" label="Jumlah Dibayar (Rp)" type="number"
                            :value="$tagihan->total" :required="true" />
                        <x-form.select name="metode" label="Metode Pembayaran" :required="true"
                            :options="['transfer' => 'Transfer Bank', 'tunai' => 'Tunai', 'qris' => 'QRIS']" />
                        <x-form.file-upload name="bukti_transfer" label="Bukti Transfer (opsional)"
                            accept=".jpg,.jpeg,.png,.pdf" />
                        <div class="flex gap-3 mt-2">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">Kirim</button>
                            <button type="button" @click="open = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('penyewa.tagihan.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
        </div>
    </div>
</div>
@endsection
