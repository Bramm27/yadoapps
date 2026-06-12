@extends('layouts.app')

@section('title', 'Tagihan Saya')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Tagihan Saya</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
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
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $t->periode_bulan->format('F Y') }}</td>
                    <td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $t->jatuh_tempo->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$t->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('penyewa.tagihan.show', $t) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-4">
                    <x-empty-state title="Belum ada tagihan" />
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($tagihan, 'hasPages') && $tagihan->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $tagihan->links() }}</div>
    @endif
</div>
@endsection
