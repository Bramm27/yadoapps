<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use App\Models\Kontrak;
use Illuminate\Http\Request;

class LaporanKerusakanController extends Controller
{
    public function index()
    {
        $kontrak = Kontrak::where('penyewa_id', auth()->id())->aktif()->first();

        $laporan = $kontrak
            ? LaporanKerusakan::where('kontrak_id', $kontrak->id)->latest()->paginate(15)
            : collect();

        return view('penyewa.kerusakan.index', compact('laporan'));
    }

    public function create()
    {
        $kontrak = Kontrak::where('penyewa_id', auth()->id())->aktif()->first();
        if (!$kontrak) return redirect()->route('penyewa.dashboard')->with('error', 'Tidak ada kontrak aktif.');
        return view('penyewa.kerusakan.create', compact('kontrak'));
    }

    public function store(Request $request)
    {
        $kontrak = Kontrak::where('penyewa_id', auth()->id())->aktif()->firstOrFail();

        $request->validate([
            'judul'     => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'urgensi'   => 'required|in:rendah,sedang,tinggi,darurat',
            'foto.*'    => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $laporan = LaporanKerusakan::create([
            'kontrak_id' => $kontrak->id,
            'judul'      => $request->judul,
            'deskripsi'  => $request->deskripsi,
            'urgensi'    => $request->urgensi,
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('laporan/foto', 'public');
                $laporan->foto()->create(['path' => $path, 'tipe' => 'sebelum']);
            }
        }

        return redirect()->route('penyewa.kerusakan.index')
            ->with('success', 'Laporan kerusakan berhasil dikirim.');
    }

    public function show(LaporanKerusakan $laporan)
    {
        $laporan->load(['kontrak.unit', 'teknisi', 'foto']);
        if ($laporan->kontrak->penyewa_id !== auth()->id()) abort(403);
        return view('penyewa.kerusakan.show', compact('laporan'));
    }

    public function konfirmasi(LaporanKerusakan $laporan)
    {
        $laporan->load('kontrak');
        if ($laporan->kontrak->penyewa_id !== auth()->id()) abort(403);

        $laporan->update([
            'konfirmasi_penyewa' => 1,
            'status'             => 'ditutup',
        ]);

        return back()->with('success', 'Kerusakan dikonfirmasi selesai.');
    }
}
