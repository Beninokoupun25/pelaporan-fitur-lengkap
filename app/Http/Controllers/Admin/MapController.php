<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;

class MapController extends Controller
{
    /**
     * Display the map page for admin.
     */
    public function index()
    {
        // Statistik untuk ditampilkan di peta
        $statistik = [
            'total' => Laporan::count(),
            'dengan_lokasi' => Laporan::whereNotNull('latitude')->whereNotNull('longitude')->count(),
        ];

        // Titik pusat peta (Ambon)
        $centerLat = -3.6554;
        $centerLng = 128.1908;

        return view('admin.map.index', compact('statistik', 'centerLat', 'centerLng'));
    }

    /**
     * Get all reports for map markers.
     */
    public function getLaporan(Request $request)
    {
        $query = Laporan::with('user')
            ->select('id', 'judul', 'deskripsi', 'lokasi', 'latitude', 'longitude', 'status', 'foto', 'user_id', 'created_at')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '' && $request->status != 'all') {
            $query->where('status', $request->status);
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
                'foto' => $laporan->foto ? asset('storage/'.$laporan->foto) : null,
                'pelapor' => $laporan->user->name,
                'tanggal' => $laporan->created_at->format('d/m/Y H:i'),
            ];
        });

        return response()->json($data);
    }

    /**
     * Get single report detail.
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
            'dengan_lokasi' => Laporan::whereNotNull('latitude')->whereNotNull('longitude')->count(),
        ];

        return response()->json($statistik);
    }

    /**
     * Export map data.
     */
    public function export(Request $request)
    {
        $laporans = Laporan::with('user')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        // Create CSV
        $filename = 'map-data-' . date('Y-m-d-His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Add BOM for Excel
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($handle, [
            'ID', 'Judul', 'Lokasi', 'Latitude', 'Longitude', 
            'Status', 'Pelapor', 'Tanggal'
        ]);

        // Data
        foreach ($laporans as $laporan) {
            fputcsv($handle, [
                $laporan->id,
                $laporan->judul,
                $laporan->lokasi,
                $laporan->latitude,
                $laporan->longitude,
                $this->getStatusText($laporan->status),
                $laporan->user->name,
                $laporan->created_at->format('d/m/Y H:i')
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Export to KML format.
     */
    public function exportKml(Request $request)
    {
        $laporans = Laporan::with('user')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $filename = 'map-data-' . date('Y-m-d-His') . '.kml';
        
        header('Content-Type: application/vnd.google-earth.kml+xml');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $kml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $kml .= '<kml xmlns="http://www.opengis.net/kml/2.2">' . "\n";
        $kml .= '  <Document>' . "\n";
        $kml .= '    <name>Peta Sampah Ilegal</name>' . "\n";

        foreach ($laporans as $laporan) {
            $kml .= '    <Placemark>' . "\n";
            $kml .= '      <name>' . htmlspecialchars($laporan->judul) . '</name>' . "\n";
            $kml .= '      <description>' . htmlspecialchars($laporan->deskripsi) . '</description>' . "\n";
            $kml .= '      <Point>' . "\n";
            $kml .= '        <coordinates>' . $laporan->longitude . ',' . $laporan->latitude . ',0</coordinates>' . "\n";
            $kml .= '      </Point>' . "\n";
            $kml .= '    </Placemark>' . "\n";
        }

        $kml .= '  </Document>' . "\n";
        $kml .= '</kml>';

        echo $kml;
        exit;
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
}