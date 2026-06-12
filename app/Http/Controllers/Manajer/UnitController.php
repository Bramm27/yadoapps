<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\UnitTipe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $units = Unit::with(['tipe', 'pemilik'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->search, fn($q, $s) => $q->where('nama', 'like', "%$s%")
                ->orWhere('kode_unit', 'like', "%$s%"))
            ->latest()
            ->paginate(15);

        return view('manajer.unit.index', compact('units'));
    }

    public function create()
    {
        $tipes   = UnitTipe::all();
        $pemilik = User::where('role', 'pemilik')->where('is_active', 1)->get();
        return view('manajer.unit.create', compact('tipes', 'pemilik'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pemilik_id'   => 'required|exists:users,id',
            'unit_tipe_id' => 'required|exists:unit_tipe,id',
            'kode_unit'    => 'required|string|max:20|unique:units',
            'nama'         => 'required|string|max:100',
            'alamat'       => 'required|string',
            'luas'         => 'required|numeric|min:1',
            'harga_sewa'   => 'required|numeric|min:1',
            'deposit'      => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
        ]);

        Unit::create($data);

        return redirect()->route('manajer.unit.index')
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    public function show(Unit $unit)
    {
        $unit->load(['tipe', 'pemilik', 'fasilitas', 'foto']);
        return view('manajer.unit.show', compact('unit'));
    }

    public function edit(Unit $unit)
    {
        $tipes   = UnitTipe::all();
        $pemilik = User::where('role', 'pemilik')->where('is_active', 1)->get();
        return view('manajer.unit.edit', compact('unit', 'tipes', 'pemilik'));
    }

    public function update(Request $request, Unit $unit)
    {
        $data = $request->validate([
            'pemilik_id'   => 'required|exists:users,id',
            'unit_tipe_id' => 'required|exists:unit_tipe,id',
            'kode_unit'    => 'required|string|max:20|unique:units,kode_unit,' . $unit->id,
            'nama'         => 'required|string|max:100',
            'alamat'       => 'required|string',
            'luas'         => 'required|numeric|min:1',
            'harga_sewa'   => 'required|numeric|min:1',
            'deposit'      => 'required|numeric|min:0',
            'status'       => 'required|in:tersedia,disewa,perawatan',
            'deskripsi'    => 'nullable|string',
        ]);

        $unit->update($data);

        return redirect()->route('manajer.unit.index')
            ->with('success', 'Unit berhasil diupdate.');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->status === 'disewa') {
            return redirect()->route('manajer.unit.index')
                ->with('error', 'Unit sedang disewa, tidak bisa dihapus.');
        }

        if ($unit->status === 'perawatan') {
            return redirect()->route('manajer.unit.index')
                ->with('error', 'Unit sedang dalam perawatan, tidak bisa dihapus.');
        }

        $unit->delete();
        return redirect()->route('manajer.unit.index')
            ->with('success', 'Unit berhasil dihapus.');
    }
}
