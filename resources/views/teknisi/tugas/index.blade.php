@extends('layouts.app')

@section('title', 'Tugas Saya')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="text-base font-semibold text-slate-800">Tugas Saya</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Judul</th>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-center">Urgensi</th>
                    <th class="px-6 py-3 text-left">Dilaporkan</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($tugas as $t)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $t->judul }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $t->kontrak->unit->nama ?? '-' }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$t->urgensi" /></td>
                    <td class="px-6 py-3 text-slate-500">{{ $t->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$t->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('teknisi.tugas.show', $t) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-4">
                    <x-empty-state title="Belum ada tugas" />
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tugas->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $tugas->links() }}</div>
    @endif
</div>
@endsection
