<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\PermohonanSewa;
use App\Models\Kontrak;
use Illuminate\Http\Request;

class PermohonanController extends Controller
{
    public function index(Request $request)
    {
        $permohonan = PermohonanSewa::with(['unit', 'penyewa'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        return view('manajer.permohonan.index', compact('permohonan'));
    }

    public function show(PermohonanSewa $permohonan)
    {
        $permohonan->load(['unit', 'penyewa', 'dokumen']);
        return view('manajer.permohonan.show', compact('permohonan'));
    }

    public function setujui(PermohonanSewa $permohonan)
    {
        if ($permohonan->status !== 'pending') {
            return back()->with('error', 'Permohonan tidak dalam status pending.');
        }

        $permohonan->update(['status' => 'diverifikasi']);

        return back()->with('success', 'Permohonan disetujui. Silakan buat kontrak.');
    }

    public function tolak(Request $request, PermohonanSewa $permohonan)
    {
        $request->validate(['alasan_tolak' => 'required|string']);

        $permohonan->update([
            'status'      => 'ditolak',
            'alasan_tolak'=> $request->alasan_tolak,
        ]);

        return back()->with('success', 'Permohonan ditolak.');
    }
}
