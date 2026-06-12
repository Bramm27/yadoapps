<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'tugas_baru'      => LaporanKerusakan::where('teknisi_id', $user->id)->where('status', 'ditugaskan')->count(),
            'tugas_dikerjakan'=> LaporanKerusakan::where('teknisi_id', $user->id)->where('status', 'dikerjakan')->count(),
            'tugas_selesai'   => LaporanKerusakan::where('teknisi_id', $user->id)->where('status', 'selesai')->count(),
        ];

        $tugasTerbaru = LaporanKerusakan::where('teknisi_id', $user->id)
            ->whereIn('status', ['ditugaskan', 'dikerjakan'])
            ->with('kontrak.unit')
            ->latest()
            ->take(5)
            ->get();

        return view('teknisi.dashboard', compact('stats', 'tugasTerbaru'));
    }
}
