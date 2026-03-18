<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\User;
use App\Models\Penanganan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    /**
     * Display statistics dashboard.
     */
    public function index()
    {
        $data = [
            // Statistik Umum
            'total_laporan' => Laporan::count(),
            'total_user' => User::count(),
            'total_masyarakat' => User::where('role', 'masyarakat')->count(),
            'total_petugas' => User::where('role', 'petugas')->count(),
            'total_admin' => User::where('role', 'admin')->count(),
            
            // Statistik Laporan per Status
            'laporan_pending' => Laporan::where('status', 'pending')->count(),
            'laporan_diverifikasi' => Laporan::where('status', 'diverifikasi')->count(),
            'laporan_diproses' => Laporan::where('status', 'diproses')->count(),
            'laporan_selesai' => Laporan::where('status', 'selesai')->count(),
            'laporan_ditolak' => Laporan::where('status', 'ditolak')->count(),
            
            // Statistik Waktu
            'laporan_hari_ini' => Laporan::whereDate('created_at', Carbon::today())->count(),
            'laporan_minggu_ini' => Laporan::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
            'laporan_bulan_ini' => Laporan::whereMonth('created_at', Carbon::now()->month)
                                          ->whereYear('created_at', Carbon::now()->year)
                                          ->count(),
            'laporan_tahun_ini' => Laporan::whereYear('created_at', Carbon::now()->year)->count(),
            
            // Data untuk Grafik
            'laporan_per_bulan' => $this->getLaporanPerBulan(),
            'laporan_per_status' => $this->getLaporanPerStatus(),
            'laporan_per_kecamatan' => $this->getLaporanPerKecamatan(),
            'aktivitas_petugas' => $this->getAktivitasPetugas(),
            'top_pelapor' => $this->getTopPelapor(),
            'waktu_penanganan' => $this->getWaktuPenanganan(),
        ];

        return view('admin.statistik.index', $data);
    }

    /**
     * Get laporan per bulan for chart.
     */
    private function getLaporanPerBulan()
    {
        $tahun = Carbon::now()->year;
        
        $data = Laporan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $labels = [];
        $values = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = $bulan[$i];
            $found = $data->firstWhere('bulan', $i);
            $values[] = $found ? $found->total : 0;
        }

        return [
            'labels' => $labels,
            'values' => $values
        ];
    }

    /**
     * Get laporan per status for pie chart.
     */
    private function getLaporanPerStatus()
    {
        return [
            'labels' => ['Pending', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'],
            'values' => [
                Laporan::where('status', 'pending')->count(),
                Laporan::where('status', 'diverifikasi')->count(),
                Laporan::where('status', 'diproses')->count(),
                Laporan::where('status', 'selesai')->count(),
                Laporan::where('status', 'ditolak')->count()
            ],
            'warna' => ['#ffc107', '#17a2b8', '#007bff', '#28a745', '#dc3545']
        ];
    }

    /**
     * Get laporan per kecamatan/lokasi.
     */
    private function getLaporanPerKecamatan()
    {
        return Laporan::select('lokasi', DB::raw('COUNT(*) as total'))
            ->groupBy('lokasi')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get aktivitas petugas.
     */
    private function getAktivitasPetugas()
    {
        return User::where('role', 'petugas')
            ->withCount(['penanganans as total_penanganan'])
            ->withCount(['penanganans as selesai' => function($query) {
                $query->where('status', 'selesai');
            }])
            ->withCount(['penanganans as diproses' => function($query) {
                $query->where('status', 'diproses');
            }])
            ->orderBy('total_penanganan', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get top pelapor (masyarakat dengan laporan terbanyak).
     */
    private function getTopPelapor()
    {
        return User::where('role', 'masyarakat')
            ->withCount('laporans')
            ->orderBy('laporans_count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get rata-rata waktu penanganan.
     */
    private function getWaktuPenanganan()
    {
        $rataSelesai = Laporan::where('status', 'selesai')
            ->select(DB::raw('AVG(DATEDIFF(updated_at, created_at)) as rata_hari'))
            ->first();

        $maksCepat = Laporan::where('status', 'selesai')
            ->select(DB::raw('MIN(DATEDIFF(updated_at, created_at)) as tercepat'))
            ->first();

        $maksLambat = Laporan::where('status', 'selesai')
            ->select(DB::raw('MAX(DATEDIFF(updated_at, created_at)) as terlama'))
            ->first();

        return [
            'rata_rata' => round($rataSelesai->rata_hari ?? 0, 1),
            'tercepat' => $maksCepat->tercepat ?? 0,
            'terlama' => $maksLambat->terlama ?? 0
        ];
    }

    /**
     * API: Get statistik realtime.
     */
    public function getRealtime()
    {
        $data = [
            'total_laporan' => Laporan::count(),
            'laporan_hari_ini' => Laporan::whereDate('created_at', Carbon::today())->count(),
            'laporan_pending' => Laporan::where('status', 'pending')->count(),
            'laporan_diproses' => Laporan::whereIn('status', ['diverifikasi', 'diproses'])->count(),
            'laporan_selesai' => Laporan::where('status', 'selesai')->count(),
        ];

        return response()->json($data);
    }

    /**
     * API: Get statistik per bulan.
     */
    public function getPerBulan(Request $request)
    {
        $tahun = $request->get('tahun', Carbon::now()->year);
        
        $data = Laporan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return response()->json($data);
    }

    /**
     * API: Get statistik per status.
     */
    public function getPerStatus()
    {
        return response()->json($this->getLaporanPerStatus());
    }

    /**
     * Export statistik ke PDF.
     */
    public function exportPdf()
    {
        $data = [
            'total_laporan' => Laporan::count(),
            'laporan_per_status' => $this->getLaporanPerStatus(),
            'laporan_per_bulan' => $this->getLaporanPerBulan(),
            'tanggal_export' => Carbon::now()->format('d/m/Y H:i:s'),
            'periode' => 'Tahun ' . Carbon::now()->year
        ];

        // Untuk sementara redirect dengan pesan
        return redirect()->back()->with('info', 'Fitur export PDF sedang dalam pengembangan');
    }

    /**
     * Export statistik ke Excel.
     */
    public function exportExcel()
    {
        // Untuk sementara redirect dengan pesan
        return redirect()->back()->with('info', 'Fitur export Excel sedang dalam pengembangan');
    }
}