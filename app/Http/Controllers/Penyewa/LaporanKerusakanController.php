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
        // Ambil SEMUA kontrak aktif penyewa, bukan hanya yang pertama
        $kontrakIds = Kontrak::where('penyewa_id', auth()->id())
            ->aktif()
            ->pluck('id');

        $laporan = $kontrakIds->isNotEmpty()
            ? LaporanKerusakan::whereIn('kontrak_id', $kontrakIds)
                ->latest()
                ->paginate(15)
            : collect();

        return view('penyewa.kerusakan.index', compact('laporan'));
    }

    public function create()
    {
        $kontrakList = Kontrak::where('penyewa_id', auth()->id())
            ->aktif()
            ->with('unit')
            ->get();

        if ($kontrakList->isEmpty()) {
            return redirect()->route('penyewa.dashboard')
                ->with('error', 'Tidak ada kontrak aktif.');
        }

        // Jika hanya 1 kontrak, langsung pakai
        $kontrak = $kontrakList->count() === 1 ? $kontrakList->first() : null;

        return view('penyewa.kerusakan.create', compact('kontrakList', 'kontrak'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kontrak_id' => 'required|exists:kontrak,id',
            'judul'      => 'required|string|max:150',
            'deskripsi'  => 'required|string',
            'urgensi'    => 'required|in:rendah,sedang,tinggi,darurat',
            'foto.*'     => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Pastikan kontrak milik penyewa ini
        $kontrak = Kontrak::where('id', $request->kontrak_id)
            ->where('penyewa_id', auth()->id())
            ->aktif()
            ->firstOrFail();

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
