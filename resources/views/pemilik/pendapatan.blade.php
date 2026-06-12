@extends('layouts.app')

@section('title', 'Pendapatan')

@section('content')
<div class="mb-6">
    <x-card-stat label="Total Pendapatan" :value="'Rp ' . number_format($total, 0, ',', '.')" color="emerald" />
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Kontrak Aktif</h2>
    </div>
    @forelse($kontrak as $k)
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between text-sm">
        <div>
            <p class="font-medium text-slate-800">{{ $k->unit->nama }}</p>
            <p class="text-xs text-slate-500">{{ $k->penyewa->name }} · {{ $k->nomor_kontrak }}</p>
        </div>
        <p class="font-medium text-slate-700">Rp {{ number_format($k->harga_sewa_kontrak, 0, ',', '.') }}/bln</p>
    </div>
    @empty
    <div class="px-6 py-4"><x-empty-state title="Belum ada kontrak aktif" /></div>
    @endforelse
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Riwayat Pembayaran Lunas</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-left">Periode</th>
                    <th class="px-6 py-3 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($tagihan_lunas as $t)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $t->kontrak->unit->nama }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $t->periode_bulan->format('F Y') }}</td>
                    <td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-6 py-4"><x-empty-state title="Belum ada pembayaran" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tagihan_lunas->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $tagihan_lunas->links() }}</div>
    @endif
</div>
@endsection
