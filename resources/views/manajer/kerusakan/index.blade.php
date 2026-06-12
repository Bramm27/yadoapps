@extends('layouts.app')

@section('title', 'Laporan Kerusakan')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Daftar Laporan Kerusakan</h2>
    </div>

    <div class="px-6 py-3 border-b border-slate-100">
        <form method="GET" class="flex gap-3">
            <select name="status" class="px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="dilaporkan" {{ request('status') == 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                <option value="ditugaskan" {{ request('status') == 'ditugaskan' ? 'selected' : '' }}>Ditugaskan</option>
                <option value="dikerjakan" {{ request('status') == 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditutup" {{ request('status') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200">Filter</button>
            @if(request('status'))
                <a href="{{ route('manajer.kerusakan.index') }}" class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Judul</th>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-left">Penyewa</th>
                    <th class="px-6 py-3 text-center">Urgensi</th>
                    <th class="px-6 py-3 text-left">Teknisi</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($laporan as $l)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $l->judul }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $l->kontrak->unit->nama }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $l->kontrak->penyewa->name }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$l->urgensi" /></td>
                    <td class="px-6 py-3 text-slate-500">{{ $l->teknisi->name ?? '-' }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$l->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('manajer.kerusakan.show', $l) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-4"><x-empty-state title="Belum ada laporan kerusakan" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($laporan->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $laporan->links() }}</div>
    @endif
</div>
@endsection
