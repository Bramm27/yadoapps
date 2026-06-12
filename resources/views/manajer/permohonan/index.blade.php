@extends('layouts.app')

@section('title', 'Permohonan Sewa')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Daftar Permohonan</h2>
    </div>

    {{-- Filter --}}
    <div class="px-6 py-3 border-b border-slate-100">
        <form method="GET" class="flex gap-3">
            <select name="status" class="px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="diverifikasi" {{ request('status') == 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="dibuat_kontrak" {{ request('status') == 'dibuat_kontrak' ? 'selected' : '' }}>Dibuat Kontrak</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200">Filter</button>
            @if(request('status'))
                <a href="{{ route('manajer.permohonan.index') }}" class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Penyewa</th>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-left">Tanggal</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($permohonan as $p)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3">
                        <p class="font-medium text-slate-800">{{ $p->penyewa->name }}</p>
                        <p class="text-xs text-slate-500">{{ $p->penyewa->email }}</p>
                    </td>
                    <td class="px-6 py-3 text-slate-600">{{ $p->unit->nama ?? 'Unit dihapus' }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $p->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$p->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('manajer.permohonan.show', $p) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-4"><x-empty-state title="Belum ada permohonan" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($permohonan->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $permohonan->links() }}</div>
    @endif
</div>
@endsection
