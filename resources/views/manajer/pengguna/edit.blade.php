@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-6">Edit Pengguna</h2>
        <form method="POST" action="{{ route('manajer.pengguna.update', $pengguna) }}">
            @csrf @method('PUT')
            <x-form.input name="name"  label="Nama Lengkap" :required="true" :value="$pengguna->name" />
            <x-form.input name="email" label="Email"        :required="true" type="email" :value="$pengguna->email" />
            <x-form.input name="phone" label="Telepon"      type="tel" :value="$pengguna->phone" />
            <x-form.select name="role" label="Role" :required="true"
                :options="['penyewa' => 'Penyewa', 'pemilik' => 'Pemilik', 'teknisi' => 'Teknisi', 'manajer' => 'Manajer']"
                :selected="$pengguna->role" />
            <x-form.input name="password" label="Password Baru"
                type="password" placeholder="Kosongkan jika tidak ingin mengubah" />
            <div class="flex gap-3 mt-4">
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    Update
                </button>
                <a href="{{ route('manajer.pengguna.index') }}"
                    class="px-6 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
