@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<div class="max-w-lg">

    {{-- Info Akun --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-4">
        <h2 class="text-base font-semibold text-slate-800 mb-4">Informasi Akun</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-500">Nama</p>
                <p class="font-medium text-slate-800">{{ auth()->user()->name }}</p>
            </div>
            <div>
                <p class="text-slate-500">Email</p>
                <p class="font-medium text-slate-800">{{ auth()->user()->email }}</p>
            </div>
            <div>
                <p class="text-slate-500">Telepon</p>
                <p class="font-medium text-slate-800">{{ auth()->user()->phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-500">Role</p>
                <x-badge-status :status="auth()->user()->role" />
            </div>
        </div>
    </div>

    {{-- Ganti Password --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-4">Ganti Password</h2>
        <form method="POST" action="{{ route(auth()->user()->role . '.profile.password') }}">
            @csrf @method('PATCH')
            <x-form.input name="current_password" label="Password Saat Ini"
                type="password" :required="true" />
            <x-form.input name="password" label="Password Baru"
                type="password" :required="true" />
            <x-form.input name="password_confirmation" label="Konfirmasi Password Baru"
                type="password" :required="true" />
            <div class="flex gap-3 mt-4">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg
                           hover:bg-indigo-700 transition">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
