<?php
namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Kontrak;

class PendapatanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Kontrak aktif unit milik pemilik ini
        $kontrak = Kontrak::whereHas('unit', fn($q) => $q->where('pemilik_id', $user->id))
            ->with(['unit', 'penyewa'])
            ->aktif()
            ->get();

        // Tagihan lunas DAN terlambat (keduanya sudah dibayar)
        $tagihan_lunas = Tagihan::whereHas('kontrak.unit', fn($q) => $q->where('pemilik_id', $user->id))
            ->whereIn('status', ['lunas', 'terlambat'])
            ->with(['kontrak.unit'])
            ->latest()
            ->paginate(15);

        // Total dihitung langsung dari DB, bukan dari paginated collection
        $total = Tagihan::whereHas('kontrak.unit', fn($q) => $q->where('pemilik_id', $user->id))
            ->whereIn('status', ['lunas', 'terlambat'])
            ->get()
            ->sum(fn($t) => $t->total); // pakai accessor total (sewa+listrik+air)

        return view('pemilik.pendapatan', compact('kontrak', 'tagihan_lunas', 'total'));
    }
}
