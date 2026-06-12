<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\PermohonanSewa;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PermohonanController extends Controller
{
    public function index()
    {
        $permohonan = PermohonanSewa::with('unit')
            ->where('penyewa_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('penyewa.permohonan.index', compact('permohonan'));
    }

    public function create()
    {
        $units = Unit::tersedia()->with('tipe')->get();
        return view('penyewa.permohonan.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id'     => 'required|exists:units,id',
            'dokumen_ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'catatan'     => 'nullable|string',
        ]);

        $existing = PermohonanSewa::where('penyewa_id', auth()->id())
            ->where('unit_id', $request->unit_id)
            ->whereIn('status', ['pending', 'diverifikasi'])
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah memiliki permohonan aktif untuk unit ini.');
        }

        $path = $request->file('dokumen_ktp')->store('dokumen/ktp', 'public');

        PermohonanSewa::create([
            'unit_id'     => $request->unit_id,
            'penyewa_id'  => auth()->id(),
            'dokumen_ktp' => $path,
            'catatan'     => $request->catatan,
        ]);

        return redirect()->route('penyewa.permohonan.index')
            ->with('success', 'Permohonan berhasil diajukan.');
    }
}
