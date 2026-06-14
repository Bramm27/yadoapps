@props(['status' => ''])

@php
$map = [
    // Unit
    'tersedia'          => 'bg-emerald-100 text-emerald-700',
    'disewa'            => 'bg-blue-100 text-blue-700',
    'perawatan'         => 'bg-amber-100 text-amber-700',
    // Permohonan
    'pending'           => 'bg-amber-100 text-amber-700',
    'diverifikasi'      => 'bg-blue-100 text-blue-700',
    'ditolak'           => 'bg-red-100 text-red-700',
    'dibuat_kontrak'    => 'bg-emerald-100 text-emerald-700',
    // Kontrak
    'aktif'             => 'bg-emerald-100 text-emerald-700',
    'selesai'           => 'bg-slate-100 text-slate-600',
    'dibatalkan'        => 'bg-red-100 text-red-700',
    // Tagihan
    'belum_bayar'       => 'bg-amber-100 text-amber-700',
    'menunggu_konfirmasi' => 'bg-blue-100 text-blue-700',
    'lunas'             => 'bg-emerald-100 text-emerald-700',
    'terlambat'         => 'bg-red-100 text-red-700',
    // Kerusakan
    'dilaporkan'        => 'bg-amber-100 text-amber-700',
    'ditugaskan'        => 'bg-blue-100 text-blue-700',
    'dikerjakan'        => 'bg-indigo-100 text-indigo-700',
    'selesai'           => 'bg-emerald-100 text-emerald-700',
    'ditutup'           => 'bg-slate-100 text-slate-600',
    // Deposit
    'ditahan'           => 'bg-amber-100 text-amber-700',
    'dikembalikan'      => 'bg-emerald-100 text-emerald-700',
    'dipotong'          => 'bg-red-100 text-red-700',
    // Tambahkan ke $classMap
    'penyewa'  => 'bg-blue-50 text-blue-700 ring-blue-200',
    'pemilik'  => 'bg-purple-50 text-purple-700 ring-purple-200',
    'teknisi'  => 'bg-orange-50 text-orange-700 ring-orange-200',
    'manajer'  => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
];
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $map[$status] ?? 'bg-slate-100 text-slate-600' }}">
    {{ str_replace('_', ' ', $status) }}
</span>
