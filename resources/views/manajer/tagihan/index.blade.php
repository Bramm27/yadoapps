@extends('layouts.app')

@section('title', 'Tagihan')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Daftar Tagihan</h2>
    </div>

    <div class="px-6 py-3 border-b border-slate-100">
        <form method="GET" class="flex gap-3">
            <select name="status" class="px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="belum_bayar" {{ request('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                <option value="menunggu_konfirmasi" {{ request('status') == 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200">Filter</button>
            @if(request('status'))
                <a href="{{ route('manajer.tagihan.index') }}" class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Penyewa</th>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-left">Periode</th>
                    <th class="px-6 py-3 text-right">Total</th>
                    <th class="px-6 py-3 text-left">Jatuh Tempo</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($tagihan as $t)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $t->kontrak->penyewa->name }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $t->kontrak->unit->nama }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $t->periode_bulan->format('F Y') }}</td>
                    <td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $t->jatuh_tempo->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$t->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('manajer.tagihan.show', $t) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-4"><x-empty-state title="Belum ada tagihan" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tagihan->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $tagihan->links() }}</div>
    @endif
</div>
@endsection
