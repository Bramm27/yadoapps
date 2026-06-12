@extends('layouts.app')

@section('title', 'Kontrak Sewa')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Daftar Kontrak</h2>
        <a href="{{ route('manajer.permohonan.index') }}?status=diverifikasi"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            + Buat Kontrak
        </a>
    </div>

    <div class="px-6 py-3 border-b border-slate-100">
        <form method="GET" class="flex gap-3">
            <select name="status" class="px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200">Filter</button>
            @if(request('status'))
                <a href="{{ route('manajer.kontrak.index') }}" class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">No. Kontrak</th>
                    <th class="px-6 py-3 text-left">Penyewa</th>
                    <th class="px-6 py-3 text-left">Unit</th>
                    <th class="px-6 py-3 text-left">Periode</th>
                    <th class="px-6 py-3 text-right">Harga Sewa</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($kontrak as $k)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-mono text-xs text-slate-600">{{ $k->nomor_kontrak }}</td>
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $k->penyewa->name }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $k->unit->nama }}</td>
                    <td class="px-6 py-3 text-slate-500 text-xs">
                        {{ $k->tanggal_mulai->format('d M Y') }} —
                        {{ $k->tanggal_selesai->format('d M Y') }}
                    </td>
                    <td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($k->harga_sewa_kontrak, 0, ',', '.') }}</td>
                    <td class="px-6 py-3 text-center"><x-badge-status :status="$k->status" /></td>
                    <td class="px-6 py-3 text-center">
                        <a href="{{ route('manajer.kontrak.show', $k) }}" class="text-indigo-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-4"><x-empty-state title="Belum ada kontrak" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kontrak->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $kontrak->links() }}</div>
    @endif
</div>
@endsection
