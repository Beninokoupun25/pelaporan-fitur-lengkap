<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Penanganan;
use App\Models\Notifikasi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the petugas dashboard.
     */
    public function index()
    {
        $petugasId = Auth::id();
        
        // Statistik Utama
        $data = [
            // Laporan yang perlu ditangani
            'laporan_menunggu' => Laporan::where('status', 'diverifikasi')->count(),
            
            // Penanganan aktif
            'penanganan_diproses' => Penanganan::where('petugas_id', $petugasId)
                ->where('status', 'diproses')
                ->count(),
            
            // Penanganan selesai
            'penanganan_selesai' => Penanganan::where('petugas_id', $petugasId)
                ->where('status', 'selesai')
                ->count(),
            
            // Total ditangani
            'total_ditangani' => Penanganan::where('petugas_id', $petugasId)->count(),
            
            // Persentase keberhasilan
            'persentase_berhasil' => $this->getPersentaseKeberhasilan($petugasId),
            
            // Laporan terbaru yang perlu ditangani
            'laporan_terbaru' => Laporan::with('user')
                ->where('status', 'diverifikasi')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            
            // Penanganan aktif saat ini
            'penanganan_aktif' => Penanganan::with('laporan')
                ->where('petugas_id', $petugasId)
                ->where('status', 'diproses')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            
            // Riwayat penanganan terbaru
            'riwayat_penanganan' => Penanganan::with('laporan')
                ->where('petugas_id', $petugasId)
                ->where('status', 'selesai')
                ->orderBy('updated_at', 'desc')
                ->limit(5)
                ->get(),
            
            // Statistik per bulan untuk chart
            'penanganan_per_bulan' => $this->getPenangananPerBulan($petugasId),
            
            // Statistik status
            'statistik_status' => $this->getStatistikStatus($petugasId),
            
            // Notifikasi belum dibaca
            'notifikasi_belum_dibaca' => Notifikasi::where('user_id', $petugasId)
                ->where('is_read', false)
                ->count(),
        ];

        return view('petugas.dashboard', $data);
    }

    /**
     * Get persentase keberhasilan.
     */
    private function getPersentaseKeberhasilan($petugasId)
    {
        $total = Penanganan::where('petugas_id', $petugasId)->count();
        $selesai = Penanganan::where('petugas_id', $petugasId)
            ->where('status', 'selesai')
            ->count();

        if ($total == 0) {
            return 0;
        }

        return round(($selesai / $total) * 100);
    }

    /**
     * Get penanganan per bulan untuk chart.
     */
    private function getPenangananPerBulan($petugasId)
    {
        $tahun = Carbon::now()->year;
        
        $data = Penanganan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->where('petugas_id', $petugasId)
            ->whereYear('created_at', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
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
     * Get statistik status penanganan.
     */
    private function getStatistikStatus($petugasId)
    {
        $diproses = Penanganan::where('petugas_id', $petugasId)->where('status', 'diproses')->count();
        $selesai = Penanganan::where('petugas_id', $petugasId)->where('status', 'selesai')->count();
        
        return [
            'labels' => ['Diproses', 'Selesai'],
            'values' => [$diproses, $selesai],
            'warna' => ['#007bff', '#28a745'],
            'ikon' => ['fa-spinner', 'fa-check-circle']
        ];
    }

    /**
     * API untuk data realtime.
     */
    public function getRealtimeData()
    {
        $petugasId = Auth::id();
        
        $data = [
            'laporan_menunggu' => Laporan::where('status', 'diverifikasi')->count(),
            'penanganan_diproses' => Penanganan::where('petugas_id', $petugasId)
                ->where('status', 'diproses')
                ->count(),
            'notifikasi_baru' => Notifikasi::where('user_id', $petugasId)
                ->where('is_read', false)
                ->count()
        ];

        return response()->json($data);
    }

    /**
     * Halaman Statistik Saya — Petugas
     */
    public function statistik(Request $request)
    {
        $petugasId = Auth::id();
        $tahun     = $request->input('tahun', Carbon::now()->year);

        // ── Data penanganan per bulan (tahun dipilih) ──
        $rawBulan = Penanganan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->where('petugas_id', $petugasId)
            ->whereYear('created_at', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $namaBulan = [
            1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',
            5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',
            9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'
        ];

        $labels = [];
        $values = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = $namaBulan[$i];
            $found    = $rawBulan->firstWhere('bulan', $i);
            $values[] = $found ? $found->total : 0;
        }

        // ── KPI ──
        $totalDitangani     = Penanganan::where('petugas_id', $petugasId)->count();
        $penangananDiproses = Penanganan::where('petugas_id', $petugasId)->where('status', 'diproses')->count();
        $penangananSelesai  = Penanganan::where('petugas_id', $petugasId)->where('status', 'selesai')->count();

        $persentaseBerhasil = $totalDitangani > 0
            ? round(($penangananSelesai / $totalDitangani) * 100)
            : 0;

        $bulanAktif       = collect($values)->filter(fn($v) => $v > 0)->count();
        $rataRataPerBulan = $bulanAktif > 0
            ? round(array_sum($values) / $bulanAktif, 1)
            : 0;

        // ── Statistik Status ──
        $statistikStatus = [
            'labels' => ['Diproses', 'Selesai'],
            'values' => [$penangananDiproses, $penangananSelesai],
            'warna'  => ['#17a2b8', '#28a745'],
            'ikon'   => ['fa-spinner', 'fa-check-circle'],
        ];

        // ── Riwayat Lengkap (20 terakhir) ──
        $riwayatLengkap = Penanganan::with('laporan')
            ->where('petugas_id', $petugasId)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('petugas.statistik', [
            'tahun'                => $tahun,
            'penanganan_per_bulan' => ['labels' => $labels, 'values' => $values],
            'total_ditangani'      => $totalDitangani,
            'penanganan_diproses'  => $penangananDiproses,
            'penanganan_selesai'   => $penangananSelesai,
            'persentase_berhasil'  => $persentaseBerhasil,
            'rata_rata_per_bulan'  => $rataRataPerBulan,
            'statistik_status'     => $statistikStatus,
            'riwayat_lengkap'      => $riwayatLengkap,
        ]);
    }
}