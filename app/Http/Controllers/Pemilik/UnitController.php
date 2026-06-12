<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\UnitTipe;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $units = Unit::with('tipe')
            ->where('pemilik_id', auth()->id())
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        return view('pemilik.unit.index', compact('units'));
    }

    public function create()
    {
        $tipes = UnitTipe::all();
        return view('pemilik.unit.create', compact('tipes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_tipe_id' => 'required|exists:unit_tipe,id',
            'kode_unit'    => 'required|string|max:20|unique:units',
            'nama'         => 'required|string|max:100',
            'alamat'       => 'required|string',
            'luas'         => 'required|numeric|min:1',
            'harga_sewa'   => 'required|numeric|min:1',
            'deposit'      => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
        ]);

        $data['pemilik_id'] = auth()->id();

        Unit::create($data);

        return redirect()->route('pemilik.unit.index')
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    public function show(Unit $unit)
    {
        if ($unit->pemilik_id !== auth()->id()) abort(403);
        $unit->load(['tipe', 'fasilitas']);
        return view('pemilik.unit.show', compact('unit'));
    }

    public function edit(Unit $unit)
    {
        if ($unit->pemilik_id !== auth()->id()) abort(403);
        $tipes = UnitTipe::all();
        return view('pemilik.unit.edit', compact('unit', 'tipes'));
    }

    public function update(Request $request, Unit $unit)
    {
        if ($unit->pemilik_id !== auth()->id()) abort(403);
        $data = $request->validate([
            'unit_tipe_id' => 'required|exists:unit_tipe,id',
            'kode_unit'    => 'required|string|max:20|unique:units,kode_unit,' . $unit->id,
            'nama'         => 'required|string|max:100',
            'alamat'       => 'required|string',
            'luas'         => 'required|numeric|min:1',
            'harga_sewa'   => 'required|numeric|min:1',
            'deposit'      => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
        ]);

        $unit->update($data);

        return redirect()->route('pemilik.unit.index')
            ->with('success', 'Unit berhasil diupdate.');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->pemilik_id !== auth()->id()) abort(403);

        if ($unit->status === 'disewa') {
            return redirect()->route('pemilik.unit.index')
                ->with('error', 'Unit sedang disewa, tidak bisa dihapus.');
        }

        if ($unit->status === 'perawatan') {
            return redirect()->route('pemilik.unit.index')
                ->with('error', 'Unit sedang dalam perawatan, tidak bisa dihapus.');
        }

        $unit->delete();
        return redirect()->route('pemilik.unit.index')
            ->with('success', 'Unit berhasil dihapus.');
    }
}
