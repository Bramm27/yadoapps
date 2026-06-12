@extends('layouts.app')

@section('title', 'Laporan Kerusakan')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Laporan Kerusakan</h2>
        <a href="{{ route('penyewa.kerusakan.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            + Lapor Kerusakan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Judul</th>
                    <th class="px-6 py-3 text-center">Urgensi</th>
                    <th class="px-6 py-3 text-left">Tanggal</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($laporan as $l)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $l->judul }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$l->urgensi" /></td>
                    <td class="px-6 py-3 text-slate-500">{{ $l->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$l->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('penyewa.kerusakan.show', $l) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-4">
                    <x-empty-state title="Belum ada laporan kerusakan" />
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($laporan, 'hasPages') && $laporan->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $laporan->links() }}</div>
    @endif
</div>
@endsection
