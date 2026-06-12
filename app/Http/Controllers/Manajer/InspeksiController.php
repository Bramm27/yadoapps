<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\InspeksiUnit;
use App\Models\Unit;
use App\Models\Kontrak;
use App\Models\User;
use Illuminate\Http\Request;

class InspeksiController extends Controller
{
    public function index()
    {
        $inspeksi = InspeksiUnit::with(['unit', 'kontrak', 'manajer', 'teknisi'])
            ->latest()
            ->paginate(15);

        return view('manajer.inspeksi.index', compact('inspeksi'));
    }

    public function create()
    {
        $units   = Unit::all();
        $kontrak = Kontrak::aktif()->with(['unit', 'penyewa'])->get();
        $teknisi = User::where('role', 'teknisi')->where('is_active', 1)->get();
        return view('manajer.inspeksi.create', compact('units', 'kontrak', 'teknisi'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_id'          => 'required|exists:units,id',
            'kontrak_id'       => 'nullable|exists:kontrak,id',
            'teknisi_id'       => 'nullable|exists:users,id',
            'tanggal_inspeksi' => 'required|date',
            'kondisi'          => 'required|in:baik,perlu_perbaikan,rusak_berat',
            'catatan'          => 'nullable|string',
            'biaya_perbaikan'  => 'nullable|numeric|min:0',
        ]);

        $data['manajer_id'] = auth()->id();

        InspeksiUnit::create($data);

        return redirect()->route('manajer.inspeksi.index')
            ->with('success', 'Inspeksi berhasil dicatat.');
    }

    public function show(InspeksiUnit $inspeksi)
    {
        $inspeksi->load(['unit', 'kontrak.penyewa', 'manajer', 'teknisi']);
        return view('manajer.inspeksi.show', compact('inspeksi'));
    }

    public function edit(InspeksiUnit $inspeksi)
    {
        $units   = Unit::all();
        $kontrak = Kontrak::aktif()->with(['unit', 'penyewa'])->get();
        $teknisi = User::where('role', 'teknisi')->where('is_active', 1)->get();
        return view('manajer.inspeksi.edit', compact('inspeksi', 'units', 'kontrak', 'teknisi'));
    }

    public function update(Request $request, InspeksiUnit $inspeksi)
    {
        $data = $request->validate([
            'unit_id'          => 'required|exists:units,id',
            'kontrak_id'       => 'nullable|exists:kontrak,id',
            'teknisi_id'       => 'nullable|exists:users,id',
            'tanggal_inspeksi' => 'required|date',
            'kondisi'          => 'required|in:baik,perlu_perbaikan,rusak_berat',
            'catatan'          => 'nullable|string',
            'biaya_perbaikan'  => 'nullable|numeric|min:0',
        ]);

        $inspeksi->update($data);

        return redirect()->route('manajer.inspeksi.index')
            ->with('success', 'Inspeksi berhasil diupdate.');
    }

    public function destroy(InspeksiUnit $inspeksi)
    {
        $inspeksi->delete();
        return redirect()->route('manajer.inspeksi.index')
            ->with('success', 'Inspeksi berhasil dihapus.');
    }
}
