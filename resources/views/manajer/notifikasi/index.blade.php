@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Notifikasi</h2>
        <form method="POST" action="{{ route('manajer.notifikasi.read-all') }}">
            @csrf @method('PATCH')
            <button type="submit" class="text-xs text-indigo-600 hover:underline">
                Tandai semua dibaca
            </button>
        </form>
    </div>

    @forelse($notifikasi as $n)
    <div class="px-6 py-4 border-b border-slate-100 {{ $n->is_read ? '' : 'bg-indigo-50' }}">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-slate-800">{{ $n->judul }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ $n->pesan }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
            </div>
            @if(!$n->is_read)
            <span class="w-2 h-2 rounded-full bg-indigo-500 flex-shrink-0 mt-1"></span>
            @endif
        </div>
    </div>
    @empty
    <div class="px-6 py-4">
        <x-empty-state title="Belum ada notifikasi" />
    </div>
    @endforelse

    @if($notifikasi->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $notifikasi->links() }}</div>
    @endif
</div>
@endsection
