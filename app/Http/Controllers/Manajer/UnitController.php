<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\UnitTipe;
use App\Services\KodeUnitGenerator;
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

    public function __construct(
        private readonly KodeUnitGenerator $kodeGenerator,
    ) {}

    public function store(Request $request)
    {
        $data = $request->validate([
            'pemilik_id'   => 'required|exists:users,id',
            'unit_tipe_id' => 'required|exists:unit_tipe,id',
            'nama'         => 'required|string|max:100',
            'alamat'       => 'required|string',
            'luas'         => 'required|numeric|min:1',
            'harga_sewa'   => 'required|numeric|min:1',
            'deposit'      => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
        ]);

        // Generate kode otomatis
        $data['kode_unit'] = $this->kodeGenerator->generate($data['unit_tipe_id']);

        Unit::create($data);

        return redirect()->route('manajer.unit.index')
            ->with('success', "Unit berhasil ditambahkan dengan kode {$data['kode_unit']}.");
    }

    public function show(Unit $unit)
    {
        $unit->load(['tipe', 'pemilik', 'fasilitas', 'foto']);
        return view('manajer.unit.show', compact('unit'));
    }

    public function edit(Unit $unit)
    {
    if ($unit->status === 'disewa') {
        return redirect()->route('manajer.unit.show', $unit)
            ->with('error', 'Unit sedang disewa dan tidak dapat diedit.');
    }

        $tipes   = UnitTipe::all();
        $pemilik = User::where('role', 'pemilik')->where('is_active', 1)->get();
        return view('manajer.unit.edit', compact('unit', 'tipes', 'pemilik'));
    }

    public function update(Request $request, Unit $unit)
    {
        if ($unit->status === 'disewa') {
            return redirect()->route('manajer.unit.show', $unit)
                ->with('error', 'Unit sedang disewa dan tidak dapat diedit.');
        }

        $data = $request->validate([
            'pemilik_id'   => 'required|exists:users,id',
            'unit_tipe_id' => 'required|exists:unit_tipe,id',
            'nama'         => 'required|string|max:100',
            'alamat'       => 'required|string',
            'luas'         => 'required|numeric|min:1',
            'harga_sewa'   => 'required|numeric|min:1',
            'deposit'      => 'required|numeric|min:0',
            'status'       => 'required|in:tersedia,disewa,perawatan',
            'deskripsi'    => 'nullable|string',
        ]);

        // Jika tipe berubah, generate kode baru
        if ($unit->unit_tipe_id != $data['unit_tipe_id']) {
            $data['kode_unit'] = $this->kodeGenerator->generate($data['unit_tipe_id']);
        }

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
