<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\User;
use App\Models\Notifikasi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Utama
        $data = [
            // Total Laporan
            'total_laporan' => Laporan::count(),
            'laporan_pending' => Laporan::where('status', 'pending')->count(),
            'laporan_diverifikasi' => Laporan::where('status', 'diverifikasi')->count(),
            'laporan_diproses' => Laporan::where('status', 'diproses')->count(),
            'laporan_selesai' => Laporan::where('status', 'selesai')->count(),
            'laporan_ditolak' => Laporan::where('status', 'ditolak')->count(),
            
            // Statistik User
            'total_user' => User::count(),
            'total_masyarakat' => User::where('role', 'masyarakat')->count(),
            'total_petugas' => User::where('role', 'petugas')->count(),
            'total_admin' => User::where('role', 'admin')->count(),
            
            // Laporan Terbaru
            'laporan_terbaru' => Laporan::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
            
            // Notifikasi Belum Dibaca
            'notifikasi_belum_dibaca' => Notifikasi::where('user_id', auth()->id())
                ->where('is_read', false)
                ->count(),
            
            // Grafik Laporan per Bulan
            'laporan_per_bulan' => $this->getLaporanPerBulan(),
            
            // Grafik Status Laporan
            'statistik_status' => $this->getStatistikStatus(),
            
            // Top 5 Lokasi
            'top_lokasi' => $this->getTopLokasi(),
            
            // Aktivitas Petugas
            'aktivitas_petugas' => $this->getAktivitasPetugas(),
            
            // Rata-rata Penanganan
            'rata_penanganan' => $this->getRataPenanganan(),
        ];

        return view('admin.dashboard', $data);
    }

    private function getLaporanPerBulan()
    {
        $tahun = Carbon::now()->year;
        
        $laporanPerBulan = Laporan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $namaBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $dataBulan = [];
        $dataJumlah = [];

        for ($i = 1; $i <= 12; $i++) {
            $dataBulan[] = $namaBulan[$i];
            $found = $laporanPerBulan->firstWhere('bulan', $i);
            $dataJumlah[] = $found ? $found->total : 0;
        }

        return [
            'bulan' => $dataBulan,
            'jumlah' => $dataJumlah
        ];
    }

    private function getStatistikStatus()
    {
        return [
            'labels' => ['Pending', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'],
            'data' => [
                Laporan::where('status', 'pending')->count(),
                Laporan::where('status', 'diverifikasi')->count(),
                Laporan::where('status', 'diproses')->count(),
                Laporan::where('status', 'selesai')->count(),
                Laporan::where('status', 'ditolak')->count()
            ],
            'warna' => ['#ffc107', '#17a2b8', '#007bff', '#28a745', '#dc3545']
        ];
    }

    private function getTopLokasi()
    {
        return Laporan::select('lokasi', DB::raw('COUNT(*) as total'))
            ->groupBy('lokasi')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
    }

    private function getAktivitasPetugas()
    {
        return DB::table('penanganans')
            ->join('users', 'penanganans.petugas_id', '=', 'users.id')
            ->join('laporans', 'penanganans.laporan_id', '=', 'laporans.id')
            ->select(
                'users.name as nama_petugas',
                DB::raw('COUNT(penanganans.id) as total_tangani'),
                DB::raw('SUM(CASE WHEN penanganans.status = "selesai" THEN 1 ELSE 0 END) as selesai'),
                DB::raw('SUM(CASE WHEN penanganans.status = "diproses" THEN 1 ELSE 0 END) as diproses')
            )
            ->groupBy('users.id', 'users.name')
            ->orderBy('total_tangani', 'desc')
            ->limit(5)
            ->get();
    }

    private function getRataPenanganan()
    {
        $totalLaporan = Laporan::where('status', 'selesai')->count();
        $totalHari = Laporan::where('status', 'selesai')
            ->select(DB::raw('AVG(DATEDIFF(updated_at, created_at)) as rata_hari'))
            ->first();

        return $totalLaporan > 0 ? round($totalHari->rata_hari, 1) : 0;
    }

    // API untuk data realtime
    public function getRealtimeData()
    {
        $data = [
            'total_laporan' => Laporan::count(),
            'laporan_hari_ini' => Laporan::whereDate('created_at', Carbon::today())->count(),
            'laporan_belum_ditangani' => Laporan::whereIn('status', ['pending', 'diverifikasi'])->count(),
            'notifikasi_baru' => Notifikasi::where('user_id', auth()->id())
                ->where('is_read', false)
                ->count()
        ];

        return response()->json($data);
    }

    public function getLaporanJson()
    {
        $laporans = Laporan::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function($laporan) {
                return [
                    'id' => $laporan->id,
                    'judul' => $laporan->judul,
                    'pelapor' => $laporan->user->name,
                    'lokasi' => $laporan->lokasi,
                    'latitude' => $laporan->latitude,
                    'longitude' => $laporan->longitude,
                    'status' => $laporan->status,
                    'status_badge' => $this->getStatusBadge($laporan->status),
                    'created_at' => $laporan->created_at->format('d/m/Y H:i'),
                    'foto' => $laporan->foto ? asset('storage/'.$laporan->foto) : null
                ];
            });

        return response()->json($laporans);
    }

    private function getStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'diverifikasi' => '<span class="badge bg-info">Terverifikasi</span>',
            'diproses' => '<span class="badge bg-primary">Diproses</span>',
            'selesai' => '<span class="badge bg-success">Selesai</span>',
            'ditolak' => '<span class="badge bg-danger">Ditolak</span>'
        ];

        return $badges[$status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }
}