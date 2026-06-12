@extends('layouts.app')

@section('title', 'Dashboard Pemilik')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-card-stat label="Total Unit" :value="$stats['total_unit']" color="indigo" />
    <x-card-stat label="Unit Tersedia" :value="$stats['unit_tersedia']" color="emerald" />
    <x-card-stat label="Unit Disewa" :value="$stats['unit_disewa']" color="blue" />
    <x-card-stat label="Kontrak Aktif" :value="$stats['kontrak_aktif']" color="amber" />
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h2 class="text-base font-semibold text-slate-800 mb-2">Selamat Datang, {{ auth()->user()->name }}</h2>
    <p class="text-sm text-slate-500">Pantau unit dan pendapatan properti Anda melalui menu di sidebar.</p>
</div>
@endsection
