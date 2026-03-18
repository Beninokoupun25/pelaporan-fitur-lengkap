<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\User;
use Carbon\Carbon;

class MapController extends Controller
{
    /**
     * Display the public map page.
     */
    public function index()
    {
        // Statistik untuk ditampilkan di peta publik
        $statistik = [
            'total' => Laporan::count(),
            'pending' => Laporan::where('status', 'pending')->count(),
            'diverifikasi' => Laporan::where('status', 'diverifikasi')->count(),
            'diproses' => Laporan::where('status', 'diproses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
            'ditolak' => Laporan::where('status', 'ditolak')->count(),
            'dengan_lokasi' => Laporan::whereNotNull('latitude')->whereNotNull('longitude')->count(),
        ];

        // Titik pusat peta (Ambon)
        $centerLat = -3.6554;
        $centerLng = 128.1908;

        return view('map.index', compact('statistik', 'centerLat', 'centerLng'));
    }

    /**
     * Get all reports for map markers.
     */
    public function getLaporan(Request $request)
    {
        $query = Laporan::with('user')
            ->select(
                'id', 
                'judul', 
                'deskripsi', 
                'lokasi', 
                'latitude', 
                'longitude', 
                'status', 
                'foto', 
                'user_id', 
                'created_at'
            )
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '' && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('lokasi', 'like', '%' . $search . '%');
            });
        }

        $laporans = $query->orderBy('created_at', 'desc')->get();

        // Format data untuk response
        $data = $laporans->map(function($laporan) {
            return [
                'id' => $laporan->id,
                'judul' => $laporan->judul,
                'deskripsi' => $laporan->deskripsi,
                'lokasi' => $laporan->lokasi,
                'lat' => (float) $laporan->latitude,
                'lng' => (float) $laporan->longitude,
                'status' => $laporan->status,
                'status_text' => $this->getStatusText($laporan->status),
                'status_color' => $this->getStatusColor($laporan->status),
                'foto' => $laporan->foto ? asset('storage/'.$laporan->foto) : null,
                'pelapor' => $laporan->user->name,
                'tanggal' => $laporan->created_at->format('d/m/Y H:i'),
                'tanggal_iso' => $laporan->created_at->toISOString(),
            ];
        });

        return response()->json($data);
    }

    /**
     * Get reports filtered by status for map.
     */
    public function getLaporanByStatus(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = Laporan::with('user')
            ->select('id', 'judul', 'deskripsi', 'lokasi', 'latitude', 'longitude', 'status', 'foto', 'user_id', 'created_at')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($status != 'all') {
            $query->where('status', $status);
        }

        $laporans = $query->orderBy('created_at', 'desc')->get();

        return response()->json($laporans);
    }

    /**
     * Get single report detail for popup.
     */
    public function getLaporanDetail($id)
    {
        $laporan = Laporan::with('user')->findOrFail($id);
        
        return response()->json([
            'id' => $laporan->id,
            'judul' => $laporan->judul,
            'deskripsi' => $laporan->deskripsi,
            'lokasi' => $laporan->lokasi,
            'lat' => $laporan->latitude,
            'lng' => $laporan->longitude,
            'status' => $laporan->status,
            'status_text' => $this->getStatusText($laporan->status),
            'foto' => $laporan->foto ? asset('storage/'.$laporan->foto) : null,
            'pelapor' => $laporan->user->name,
            'email_pelapor' => $laporan->user->email,
            'no_hp' => $laporan->user->no_hp,
            'tanggal' => $laporan->created_at->format('d/m/Y H:i'),
        ]);
    }

    /**
     * Get statistics for map.
     */
    public function getStatistik()
    {
        $statistik = [
            'total' => Laporan::count(),
            'pending' => Laporan::where('status', 'pending')->count(),
            'diverifikasi' => Laporan::where('status', 'diverifikasi')->count(),
            'diproses' => Laporan::where('status', 'diproses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
            'ditolak' => Laporan::where('status', 'ditolak')->count(),
            'dengan_lokasi' => Laporan::whereNotNull('latitude')->whereNotNull('longitude')->count(),
        ];

        return response()->json($statistik);
    }

    /**
     * Get heatmap data.
     */
    public function getHeatmap()
    {
        $laporans = Laporan::select('latitude', 'longitude')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function($laporan) {
                return [(float) $laporan->latitude, (float) $laporan->longitude, 1];
            });

        return response()->json($laporans);
    }

    /**
     * Get status text in Indonesian.
     */
    private function getStatusText($status)
    {
        $texts = [
            'pending' => 'Pending',
            'diverifikasi' => 'Terverifikasi',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak'
        ];

        return $texts[$status] ?? $status;
    }

    /**
     * Get status color.
     */
    private function getStatusColor($status)
    {
        $colors = [
            'pending' => '#ffc107',
            'diverifikasi' => '#17a2b8',
            'diproses' => '#007bff',
            'selesai' => '#28a745',
            'ditolak' => '#dc3545'
        ];

        return $colors[$status] ?? '#6c757d';
    }
}