@extends('layouts.app')

@section('title', 'Manajemen Unit')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    {{-- Header --}}
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Daftar Unit</h2>
        <a href="{{ route('manajer.unit.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            + Tambah Unit
        </a>
    </div>

    {{-- Filter --}}
    <div class="px-6 py-3 border-b border-slate-100 flex gap-3">
        <form method="GET" class="flex gap-3 flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama / kode unit..."
                class="px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 w-64">
            <select name="status" class="px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="disewa" {{ request('status') == 'disewa' ? 'selected' : '' }}>Disewa</option>
                <option value="perawatan" {{ request('status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200">Filter</button>
            @if(request('search') || request('status'))
                <a href="{{ route('manajer.unit.index') }}" class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Kode</th>
                    <th class="px-6 py-3 text-left">Nama Unit</th>
                    <th class="px-6 py-3 text-left">Tipe</th>
                    <th class="px-6 py-3 text-left">Pemilik</th>
                    <th class="px-6 py-3 text-right">Harga Sewa</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($units as $unit)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-mono text-xs text-slate-600">{{ $unit->kode_unit }}</td>
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $unit->nama }}</td>
                    <td class="px-6 py-3 text-slate-500 capitalize">{{ $unit->tipe->nama ?? '-' }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $unit->pemilik->name ?? '-' }}</td>
                    <td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($unit->harga_sewa, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$unit->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('manajer.unit.show', $unit) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                            <a href="{{ route('manajer.unit.edit', $unit) }}" class="text-amber-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('manajer.unit.destroy', $unit) }}"
                                  onsubmit="return confirm('Hapus unit ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-4"><x-empty-state title="Belum ada unit" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($units->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $units->links() }}
    </div>
    @endif
</div>
@endsection
