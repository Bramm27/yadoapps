@extends('layouts.app')

@section('title', 'Detail Unit')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-base font-semibold text-slate-800">{{ $unit->nama }}</h2>
            <x-badge-status :status="$unit->status" />
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><p class="text-slate-500">Kode Unit</p><p class="font-medium">{{ $unit->kode_unit }}</p></div>
            <div><p class="text-slate-500">Tipe</p><p class="font-medium capitalize">{{ $unit->tipe->nama ?? '-' }}</p></div>
            <div><p class="text-slate-500">Pemilik</p><p class="font-medium">{{ $unit->pemilik->name ?? '-' }}</p></div>
            <div><p class="text-slate-500">Luas</p><p class="font-medium">{{ $unit->luas }} m²</p></div>
            <div><p class="text-slate-500">Harga Sewa</p><p class="font-medium">Rp {{ number_format($unit->harga_sewa, 0, ',', '.') }}</p></div>
            <div><p class="text-slate-500">Deposit</p><p class="font-medium">Rp {{ number_format($unit->deposit, 0, ',', '.') }}</p></div>
        </div>

        <div class="mb-4 text-sm">
            <p class="text-slate-500 mb-1">Alamat</p>
            <p class="font-medium">{{ $unit->alamat }}</p>
        </div>

        @if($unit->deskripsi)
        <div class="mb-4 text-sm">
            <p class="text-slate-500 mb-1">Deskripsi</p>
            <p class="text-slate-700">{{ $unit->deskripsi }}</p>
        </div>
        @endif

        @if($unit->fasilitas->count())
        <div class="mb-4 text-sm">
            <p class="text-slate-500 mb-2">Fasilitas</p>
            <div class="flex flex-wrap gap-2">
                @foreach($unit->fasilitas as $f)
                <span class="px-2 py-1 bg-indigo-50 text-indigo-600 rounded text-xs">{{ $f->nama }}</span>
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex gap-3 mt-6">
            <a href="{{ route('manajer.unit.edit', $unit) }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 transition">Edit</a>
            <a href="{{ route('manajer.unit.index') }}"
               class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">Kembali</a>
        </div>
    </div>
</div>
@endsection
