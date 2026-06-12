<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\Kontrak;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_unit'    => Unit::where('pemilik_id', $user->id)->count(),
            'unit_tersedia' => Unit::where('pemilik_id', $user->id)->tersedia()->count(),
            'unit_disewa'   => Unit::where('pemilik_id', $user->id)->disewa()->count(),
            'kontrak_aktif' => Kontrak::whereHas('unit', fn($q) => $q->where('pemilik_id', $user->id))->aktif()->count(),
        ];

        return view('pemilik.dashboard', compact('stats'));
    }
}
