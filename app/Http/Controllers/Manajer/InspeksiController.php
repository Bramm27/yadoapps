<?php
namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\InspeksiUnit;
use App\Models\Unit;
use App\Models\Kontrak;
use App\Models\User;
use App\Services\DepositCalculator;  // ← tambah
use Illuminate\Http\Request;

class InspeksiController extends Controller
{
    public function __construct(
        private readonly DepositCalculator $depositCalculator,
    ) {}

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

        $data['manajer_id']      = auth()->id();
        $data['biaya_perbaikan'] = $data['biaya_perbaikan'] ?? 0;

        $inspeksi = InspeksiUnit::create($data);

        // Jika inspeksi terkait kontrak → hitung deposit & selesaikan kontrak
        if ($inspeksi->kontrak_id) {
            $kontrak = Kontrak::find($inspeksi->kontrak_id);
            if ($kontrak && $kontrak->status === 'aktif') {
                $this->depositCalculator->simpanHasil($inspeksi, $kontrak);
                // KontrakObserver otomatis set unit.status = 'tersedia'
            }
        }

        return redirect()->route('manajer.inspeksi.index')
            ->with('success', 'Inspeksi berhasil dicatat' . ($inspeksi->kontrak_id ? ' dan kontrak diselesaikan.' : '.'));
    }

    public function show(InspeksiUnit $inspeksi)
    {
        $inspeksi->load(['unit', 'kontrak.penyewa', 'manajer', 'teknisi']);

        // Hitung preview deposit jika ada kontrak aktif
        $previewDeposit = null;
        if ($inspeksi->kontrak_id && $inspeksi->kontrak) {
            $previewDeposit = $this->depositCalculator->hitung($inspeksi, $inspeksi->kontrak);
        }

        return view('manajer.inspeksi.show', compact('inspeksi', 'previewDeposit'));
    }

    public function edit(InspeksiUnit $inspeksi)
    {
        $units   = Unit::all();
        $teknisi = User::where('role', 'teknisi')->where('is_active', 1)->get();

        // Jika inspeksi sudah terkait kontrak selesai, lock kontrak_id
        if ($inspeksi->kontrak_id && $inspeksi->kontrak?->status === 'selesai') {
            // Kontrak sudah selesai — tidak boleh diubah
            return redirect()->route('manajer.inspeksi.show', $inspeksi)
                ->with('error', 'Inspeksi yang sudah menyelesaikan kontrak tidak dapat diedit.');
        }

        // Gabungkan kontrak aktif + kontrak inspeksi ini sendiri (jika ada)
        $kontrak = Kontrak::aktif()->with(['unit', 'penyewa'])->get();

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

        $data['biaya_perbaikan'] = $data['biaya_perbaikan'] ?? 0;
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
