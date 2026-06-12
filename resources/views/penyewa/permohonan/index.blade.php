@extends('layouts.app')

@section('title', 'Permohonan Saya')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Permohonan Saya</h2>
        <a href="{{ route('penyewa.permohonan.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            + Ajukan Permohonan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-left">Tanggal</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-left">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($permohonan as $p)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $p->unit->nama ?? 'Unit dihapus' }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $p->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$p->status" /></td>
                    <td class="px-6 py-3 text-slate-500 text-xs">{{ $p->alasan_tolak ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-4">
                    <x-empty-state title="Belum ada permohonan" description="Ajukan permohonan sewa unit." />
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($permohonan->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $permohonan->links() }}</div>
    @endif
</div>
@endsection
