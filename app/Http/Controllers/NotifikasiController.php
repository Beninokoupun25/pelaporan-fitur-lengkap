<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /**
     * Halaman daftar semua notifikasi milik user yang login.
     */
    public function index()
    {
        $notifikasis = Notifikasi::forUser(Auth::id())
            ->latest()
            ->paginate(15);

        $jumlahBelumDibaca = Notifikasi::forUser(Auth::id())
            ->belumDibaca()
            ->count();

        return view('notifikasi.index', compact('notifikasis', 'jumlahBelumDibaca'));
    }

    /**
     * Tandai satu notifikasi sebagai sudah dibaca (AJAX).
     */
    public function tandaiDibaca(Notifikasi $notifikasi)
    {
        // Pastikan notifikasi milik user yang login
        abort_if($notifikasi->user_id !== Auth::id(), 403);

        $notifikasi->tandaiDibaca();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'jumlah_belum_dibaca' => Notifikasi::forUser(Auth::id())->belumDibaca()->count(),
            ]);
        }

        return back();
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca (AJAX).
     */
    public function tandaiSemuaDibaca()
    {
        Notifikasi::forUser(Auth::id())
            ->belumDibaca()
            ->update(['is_read' => true]);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Semua notifikasi telah ditandai dibaca.',
            ]);
        }

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }

    /**
     * Hapus satu notifikasi.
     */
    public function hapus($id)
    {
        $notifikasi = Notifikasi::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();
            
        if (!$notifikasi) {
            return response()->json([
                'success' => false,
                'message' => 'Notifikasi tidak ditemukan'
            ], 404);
        }
        
        $notifikasi->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil dihapus'
        ]);
    }


    /**
     * Hapus semua notifikasi yang sudah dibaca.
     */
    public function hapusSudahDibaca()
    {
        Notifikasi::forUser(Auth::id())
            ->sudahDibaca()
            ->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notifikasi sudah dibaca telah dihapus.');
    }

    /**
     * Endpoint AJAX untuk polling jumlah notifikasi belum dibaca
     * (dipakai di navbar/dashboard realtime).
     */
    public function jumlahBelumDibaca()
    {
        $jumlah = Notifikasi::forUser(Auth::id())
            ->belumDibaca()
            ->count();

        $terbaru = Notifikasi::forUser(Auth::id())
            ->belumDibaca()
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($n) => [
                'id'      => $n->id,
                'judul'   => $n->judul,
                'pesan'   => \Str::limit($n->pesan, 60),
                'tipe'    => $n->tipe,
                'icon'    => $n->icon,
                'warna'   => $n->warna,
                'waktu'   => $n->waktu,
            ]);

        return response()->json([
            'jumlah'  => $jumlah,
            'terbaru' => $terbaru,
        ]);
    }
}