<?php
namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Kontrak;
use App\Models\PermohonanSewa;
use App\Services\KontrakService;
use Illuminate\Http\Request;

class KontrakController extends Controller
{
    public function __construct(
        private readonly KontrakService $kontrakService,
    ) {}

    public function index(Request $request)
    {
        $kontrak = Kontrak::with(['unit', 'penyewa', 'manajer'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);
        return view('manajer.kontrak.index', compact('kontrak'));
    }

    public function show(Kontrak $kontrak)
    {
        $kontrak->load(['unit', 'penyewa', 'manajer', 'tagihan']);
        return view('manajer.kontrak.show', compact('kontrak'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'permohonan_id'   => 'required|exists:permohonan_sewa,id',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        $permohonan = PermohonanSewa::with('unit')->findOrFail($data['permohonan_id']);

        // Pastikan permohonan masih diverifikasi
        if ($permohonan->status !== 'diverifikasi') {
            return back()->with('error', 'Permohonan tidak dalam status diverifikasi.');
        }

        $kontrak = $this->kontrakService->buat($permohonan, $data, auth()->user());

        return redirect()->route('manajer.kontrak.show', $kontrak)
            ->with('success', 'Kontrak berhasil dibuat.');
    }

    public function downloadPdf(Kontrak $kontrak)
    {
        $kontrak->loadMissing(['unit.pemilik', 'penyewa', 'manajer']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.kontrak', compact('kontrak'))
                ->setPaper('a4', 'portrait');

        $filename = 'kontrak_' . str_replace('/', '-', $kontrak->nomor_kontrak) . '.pdf';

        return $pdf->stream($filename);
    }
}
