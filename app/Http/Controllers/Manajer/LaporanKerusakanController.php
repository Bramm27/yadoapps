<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanKerusakanController extends Controller
{
    public function index(Request $request)
    {
        $laporan = LaporanKerusakan::with(['kontrak.unit', 'kontrak.penyewa', 'teknisi'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        return view('manajer.kerusakan.index', compact('laporan'));
    }

    public function show(LaporanKerusakan $laporan)
    {
        $laporan->load(['kontrak.unit', 'kontrak.penyewa', 'teknisi', 'foto']);
        $teknisi = User::where('role', 'teknisi')->where('is_active', 1)->get();
        return view('manajer.kerusakan.show', compact('laporan', 'teknisi'));
    }

    public function assign(Request $request, LaporanKerusakan $laporan)
    {
        $request->validate([
            'teknisi_id' => 'required|exists:users,id',
            'urgensi'    => 'required|in:rendah,sedang,tinggi,darurat',
        ]);

        $laporan->update([
            'teknisi_id' => $request->teknisi_id,
            'manajer_id' => auth()->id(),
            'urgensi'    => $request->urgensi,
            'status'     => 'ditugaskan',
        ]);

        return back()->with('success', 'Teknisi berhasil ditugaskan.');
    }
}
