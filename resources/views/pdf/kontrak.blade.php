{{-- resources/views/pdf/kontrak.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body        { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #0f172a; }
        h1          { font-size: 18px; text-align: center; margin-bottom: 4px; }
        .subtitle   { text-align: center; color: #64748b; margin-bottom: 24px; font-size: 11px; }
        .divider    { border-top: 2px solid #4F46E5; margin: 16px 0; }
        table       { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td      { padding: 8px 10px; text-align: left; font-size: 11px; }
        th          { background-color: #EEF2FF; color: #3730A3; font-weight: 600; }
        tr:nth-child(even) td { background-color: #F8FAFC; }
        .section    { margin-bottom: 20px; }
        .section-title { font-size: 13px; font-weight: 700; color: #4F46E5;
                          border-bottom: 1px solid #E2E8F0; padding-bottom: 4px; margin-bottom: 10px; }
        .sign-area  { display: flex; justify-content: space-between; margin-top: 40px; }
        .sign-box   { text-align: center; width: 45%; }
        .sign-line  { border-top: 1px solid #0f172a; margin-top: 60px; padding-top: 4px; }
        .badge      { display: inline-block; padding: 2px 10px; border-radius: 9999px;
                      font-size: 10px; font-weight: 600; background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>

<h1>PERJANJIAN KONTRAK SEWA</h1>
<p class="subtitle">Griya Properti — Sistem Pengelolaan Kontrakan</p>
<div class="divider"></div>

<div class="section">
    <div class="section-title">Informasi Kontrak</div>
    <table>
        <tr><th width="40%">Nomor Kontrak</th><td>{{ $kontrak->nomor_kontrak }}</td></tr>
        <tr><th>Tanggal Mulai</th><td>{{ $kontrak->tanggal_mulai->format('d F Y') }}</td></tr>
        <tr><th>Tanggal Selesai</th><td>{{ $kontrak->tanggal_selesai->format('d F Y') }}</td></tr>
        <tr><th>Status</th><td><span class="badge">{{ strtoupper($kontrak->status) }}</span></td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Data Unit</div>
    <table>
        <tr><th width="40%">Kode Unit</th><td>{{ $kontrak->unit->kode_unit }}</td></tr>
        <tr><th>Nama Unit</th><td>{{ $kontrak->unit->nama }}</td></tr>
        <tr><th>Alamat</th><td>{{ $kontrak->unit->alamat }}</td></tr>
        <tr><th>Harga Sewa / Bulan</th><td>Rp {{ number_format($kontrak->harga_sewa_kontrak, 0, ',', '.') }}</td></tr>
        <tr><th>Deposit</th><td>Rp {{ number_format($kontrak->jumlah_deposit, 0, ',', '.') }}</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Data Penyewa</div>
    <table>
        <tr><th width="40%">Nama</th><td>{{ $kontrak->penyewa->name }}</td></tr>
        <tr><th>Email</th><td>{{ $kontrak->penyewa->email }}</td></tr>
        <tr><th>Telepon</th><td>{{ $kontrak->penyewa->phone ?? '-' }}</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Data Pemilik Unit</div>
    <table>
        <tr><th width="40%">Nama</th><td>{{ $kontrak->unit->pemilik->name }}</td></tr>
        <tr><th>Email</th><td>{{ $kontrak->unit->pemilik->email }}</td></tr>
    </table>
</div>

<div class="divider"></div>
<p style="font-size:10px; color:#64748b; text-align:center;">
    Dokumen ini digenerate secara otomatis oleh sistem Griya Properti pada {{ now()->format('d F Y, H:i') }} WIB.
</p>

<table style="width:100%; margin-top:30px;">
    <tr>
        <td style="width:50%; text-align:center; padding:0 20px;">
            <p style="margin-bottom:60px;">Penyewa</p>
            <div style="border-top:1px solid #0f172a; padding-top:6px; font-size:11px;">
                {{ $kontrak->penyewa->name }}
            </div>
        </td>
        <td style="width:50%; text-align:center; padding:0 20px;">
            <p style="margin-bottom:60px;">Pengelola / Manajer</p>
            <div style="border-top:1px solid #0f172a; padding-top:6px; font-size:11px;">
                {{ $kontrak->manajer->name }}
            </div>
        </td>
    </tr>
</table>

</body>
</html>
