<?php
// app/Services/KontrakService.php

namespace App\Services;

use App\Models\Kontrak;
use App\Models\PermohonanSewa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KontrakService
{
    public function __construct(
        private readonly NotifikasiService $notifikasiService,
    ) {}

    public function buat(PermohonanSewa $permohonan, array $data, User $manajer): Kontrak
    {
        return DB::transaction(function () use ($permohonan, $data, $manajer) {
            $kontrak = Kontrak::create([
                'unit_id'              => $permohonan->unit_id,
                'penyewa_id'           => $permohonan->penyewa_id,
                'manajer_id'           => $manajer->id,
                'nomor_kontrak'        => $this->generateNomor(),
                'tanggal_mulai'        => $data['tanggal_mulai'],
                'tanggal_selesai'      => $data['tanggal_selesai'],
                'harga_sewa_kontrak'   => $permohonan->unit->harga_sewa,
                'jumlah_deposit'       => $permohonan->unit->deposit,
                'status'               => 'aktif',
            ]);

            // Update status permohonan
            $permohonan->update(['status' => 'dibuat_kontrak']);

            // Notifikasi penyewa
            $this->notifikasiService->kirim(
                $permohonan->penyewa,
                'Kontrak Sewa Dibuat',
                "Kontrak sewa {$kontrak->nomor_kontrak} untuk unit {$permohonan->unit->kode_unit} telah aktif.",
                'kontrak',
                $kontrak
            );

            return $kontrak;
        });
    }

    public function generatePdf(Kontrak $kontrak): string
    {
        $kontrak->loadMissing(['unit.pemilik', 'penyewa', 'manajer']);

        $pdf = Pdf::loadView('pdf.kontrak', compact('kontrak'))
                  ->setPaper('a4', 'portrait');

        $filename = "kontrak_{$kontrak->nomor_kontrak}.pdf";
        $path     = "kontrak/{$filename}";

        Storage::disk('public')->put($path, $pdf->output());

        $kontrak->update(['file_kontrak' => $path]);

        return $path;
    }

    private function generateNomor(): string
    {
        $tahun  = now()->year;
        $bulan  = now()->format('m');
        $urutan = Kontrak::whereYear('created_at', $tahun)->count() + 1;

        return sprintf('GRP/%d/%s/%03d', $tahun, $bulan, $urutan);
    }
}
