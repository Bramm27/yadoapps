@extends('layouts.app')

@section('title', 'Inspeksi Unit')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Daftar Inspeksi</h2>
        <a href="{{ route('manajer.inspeksi.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            + Catat Inspeksi
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-left">Tanggal</th>
                    <th class="px-6 py-3 text-left">Kondisi</th>
                    <th class="px-6 py-3 text-left">Teknisi</th>
                    <th class="px-6 py-3 text-right">Biaya</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($inspeksi as $i)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $i->unit->nama }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $i->tanggal_inspeksi->format('d M Y') }}</td>
                    <td class="px-6 py-3"><x-badge-status :status="$i->kondisi" /></td>
                    <td class="px-6 py-3 text-slate-500">{{ $i->teknisi->name ?? '-' }}</td>
                    <td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($i->biaya_perbaikan, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('manajer.inspeksi.show', $i) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                            <a href="{{ route('manajer.inspeksi.edit', $i) }}" class="text-amber-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('manajer.inspeksi.destroy', $i) }}"
                                  onsubmit="return confirm('Hapus inspeksi ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-4"><x-empty-state title="Belum ada inspeksi" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($inspeksi->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $inspeksi->links() }}</div>
    @endif
</div>
@endsection
