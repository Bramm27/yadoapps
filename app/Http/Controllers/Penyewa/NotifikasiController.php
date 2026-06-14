<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        Notifikasi::where('user_id', auth()->id())
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        return view('penyewa.notifikasi.index', compact('notifikasi'));
    }

    public function markRead(Notifikasi $notif)
    {
        if ($notif->user_id !== auth()->id()) abort(403);
        $notif->update(['is_read' => 1]);
        return back();
    }

    public function markAllRead()
    {
        Notifikasi::where('user_id', auth()->id())->update(['is_read' => 1]);
        return back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }

    public function unreadCount(): JsonResponse
    {
        $count = Notifikasi::where('user_id', auth()->id())
            ->where('is_read', 0)
            ->count();

        return response()->json(['count' => $count]);
    }
}
