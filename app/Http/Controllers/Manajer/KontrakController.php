<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Kontrak;
use App\Models\PermohonanSewa;
use App\Models\User;
use Illuminate\Http\Request;

class KontrakController extends Controller
{
    public function index(Request $request)
    {
        $kontrak = Kontrak::with(['unit', 'penyewa', 'manajer'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        return view('manajer.kontrak.index', compact('kontrak'));
    }

    public function show(Kontrak $kontrak)
    {
        $kontrak->load(['unit', 'penyewa', 'manajer', 'tagihan']);
        return view('manajer.kontrak.show', compact('kontrak'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'permohonan_id'   => 'required|exists:permohonan_sewa,id',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'harga_sewa_kontrak' => 'required|numeric|min:1',
            'jumlah_deposit'  => 'required|numeric|min:0',
        ]);

        $permohonan = PermohonanSewa::findOrFail($data['permohonan_id']);

        $kontrak = Kontrak::create([
            'unit_id'            => $permohonan->unit_id,
            'penyewa_id'         => $permohonan->penyewa_id,
            'manajer_id'         => auth()->id(),
            'nomor_kontrak'      => 'GRP/' . date('Y') . '/' . str_pad(Kontrak::count() + 1, 3, '0', STR_PAD_LEFT),
            'tanggal_mulai'      => $data['tanggal_mulai'],
            'tanggal_selesai'    => $data['tanggal_selesai'],
            'harga_sewa_kontrak' => $data['harga_sewa_kontrak'],
            'jumlah_deposit'     => $data['jumlah_deposit'],
        ]);

        $permohonan->update(['status' => 'dibuat_kontrak']);
        $permohonan->unit->update(['status' => 'disewa']);

        return redirect()->route('manajer.kontrak.show', $kontrak)
            ->with('success', 'Kontrak berhasil dibuat.');
    }
}
