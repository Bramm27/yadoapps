<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        $tugas = LaporanKerusakan::where('teknisi_id', auth()->id())
            ->with(['kontrak.unit'])
            ->latest()
            ->paginate(15);

        return view('teknisi.tugas.index', compact('tugas'));
    }

    public function show(LaporanKerusakan $laporan)
    {
        if ($laporan->teknisi_id !== auth()->id()) abort(403);
        $laporan->load(['kontrak.unit', 'kontrak.penyewa', 'foto']);
        return view('teknisi.tugas.show', compact('laporan'));
    }

    public function selesai(Request $request, LaporanKerusakan $laporan)
    {
        if ($laporan->teknisi_id !== auth()->id()) abort(403);

        $request->validate([
            'catatan_teknisi' => 'required|string',
            'biaya_perbaikan' => 'nullable|numeric|min:0',
            'foto.*'          => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $laporan->update([
            'catatan_teknisi' => $request->catatan_teknisi,
            'biaya_perbaikan' => $request->biaya_perbaikan ?? 0,
            'tanggal_selesai' => now(),
            'status'          => 'selesai',
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('laporan/foto', 'public');
                $laporan->foto()->create(['path' => $path, 'tipe' => 'sesudah']);
            }
        }

        return redirect()->route('teknisi.tugas.index')
            ->with('success', 'Tugas berhasil diselesaikan.');
    }
}
