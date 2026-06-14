@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('content')

<div class="bg-white rounded-xl border border-slate-200 shadow-sm">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Daftar Pengguna</h2>
        <a href="{{ route('manajer.pengguna.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            + Tambah Pengguna
        </a>
    </div>

    {{-- Filter --}}
    <div class="px-6 py-3 border-b border-slate-100 flex gap-3">
        <form method="GET" class="flex gap-3 w-full">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama / email..."
                   class="flex-1 px-3 py-1.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <select name="role"
                    class="px-3 py-1.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Role</option>
                <option value="pemilik"  {{ request('role') === 'pemilik'  ? 'selected' : '' }}>Pemilik</option>
                <option value="manajer"  {{ request('role') === 'manajer'  ? 'selected' : '' }}>Manajer</option>
                <option value="penyewa"  {{ request('role') === 'penyewa'  ? 'selected' : '' }}>Penyewa</option>
                <option value="teknisi"  {{ request('role') === 'teknisi'  ? 'selected' : '' }}>Teknisi</option>
            </select>
            <button type="submit"
                    class="px-4 py-1.5 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">
                Filter
            </button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Telepon</th>
                    <th class="px-6 py-3 text-center">Role</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pengguna as $user)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $user->name }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $user->email }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $user->phone ?? '-' }}</td>
                    <td class="px-6 py-3 text-center">
                        <x-badge-status :status="$user->role" />
                    </td>
                    <td class="px-6 py-3 text-center">
                        <form method="POST"
                              action="{{ route('manajer.pengguna.toggle-active', $user) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="text-xs px-2.5 py-1 rounded-full font-medium
                                           {{ $user->is_active
                                               ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
                                               : 'bg-red-50 text-red-600 hover:bg-red-100' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-3 text-center">
                        <div class="flex items-center justify-center gap-3">
                            <a href="{{ route('manajer.pengguna.edit', $user) }}"
                               class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">Edit</a>
                            @if($user->id !== auth()->id())
                            <form method="POST"
                                  action="{{ route('manajer.pengguna.destroy', $user) }}"
                                  onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="text-red-500 hover:text-red-700 text-xs font-medium">
                                    Hapus
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4">
                        <x-empty-state title="Belum ada pengguna" />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengguna->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $pengguna->links() }}
    </div>
    @endif
</div>
@endsection
