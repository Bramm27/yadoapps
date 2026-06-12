@extends('layouts.app')

@section('title', 'Unit Saya')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Unit Saya</h2>
        <a href="{{ route('pemilik.unit.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            + Tambah Unit
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Kode</th>
                    <th class="px-6 py-3 text-left">Nama Unit</th>
                    <th class="px-6 py-3 text-left">Tipe</th>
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
                    <td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($unit->harga_sewa, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$unit->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('pemilik.unit.show', $unit) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                            <a href="{{ route('pemilik.unit.edit', $unit) }}" class="text-amber-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('pemilik.unit.destroy', $unit) }}"
                                  onsubmit="return confirm('Hapus unit ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-4"><x-empty-state title="Belum ada unit" description="Tambah unit properti Anda." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($units->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $units->links() }}</div>
    @endif
</div>
@endsection
