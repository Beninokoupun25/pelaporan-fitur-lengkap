<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\User;
use App\Models\Penanganan;
use App\Models\Notifikasi;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display a listing of verified reports.
     */
    public function index(Request $request)
    {
        $query = Laporan::with('user')
            ->where('status', 'diverifikasi');

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('lokasi', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter berdasarkan lokasi
        if ($request->has('lokasi') && $request->lokasi != '') {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if (in_array($sortBy, ['judul', 'lokasi', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Statistik untuk header
        $statistik = [
            'total' => Laporan::where('status', 'diverifikasi')->count(),
            'hari_ini' => Laporan::where('status', 'diverifikasi')
                ->whereDate('created_at', Carbon::today())
                ->count(),
            'minggu_ini' => Laporan::where('status', 'diverifikasi')
                ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->count(),
            'bulan_ini' => Laporan::where('status', 'diverifikasi')
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
        ];

        // Ambil daftar lokasi unik untuk filter
        $daftarLokasi = Laporan::where('status', 'diverifikasi')
            ->select('lokasi')
            ->distinct()
            ->orderBy('lokasi')
            ->pluck('lokasi');

        $laporans = $query->paginate(15)->withQueryString();

        return view('petugas.laporan.index', compact('laporans', 'statistik', 'daftarLokasi'));
    }

    /**
     * Display the specified report.
     */
    public function show($id)
    {
        $laporan = Laporan::with('user')->findOrFail($id);
        
        // Cek apakah laporan sudah diverifikasi
        if ($laporan->status != 'diverifikasi') {
            return redirect()->route('petugas.laporan.index')
                ->with('error', 'Laporan ini tidak dapat diproses karena statusnya ' . $laporan->status);
        }

        // Cek apakah sudah ada penanganan untuk laporan ini
        $penanganan = Penanganan::where('laporan_id', $id)->first();
        
        if ($penanganan) {
            return redirect()->route('petugas.penanganan.show', $penanganan->id)
                ->with('info', 'Laporan ini sudah dalam penanganan');
        }

        // Laporan serupa di lokasi yang sama
        $laporanSerupa = Laporan::with('user')
            ->where('lokasi', 'like', '%' . substr($laporan->lokasi, 0, 20) . '%')
            ->where('id', '!=', $id)
            ->where('status', 'diverifikasi')
            ->limit(5)
            ->get();

        return view('petugas.laporan.show', compact('laporan', 'laporanSerupa'));
    }

    /**
     * Show form to process a report.
     */
    public function proses($id)
    {
        $laporan = Laporan::with('user')->findOrFail($id);
        
        // Cek apakah laporan sudah diverifikasi
        if ($laporan->status != 'diverifikasi') {
            return redirect()->route('petugas.laporan.index')
                ->with('error', 'Laporan ini tidak dapat diproses');
        }

        // Cek apakah sudah ada penanganan
        $penanganan = Penanganan::where('laporan_id', $id)->first();
        
        if ($penanganan) {
            return redirect()->route('petugas.penanganan.show', $penanganan->id)
                ->with('info', 'Laporan ini sudah dalam penanganan');
        }

        return view('petugas.penanganan.create', compact('laporan'));
    }

    /**
     * Export list of reports.
     */
    public function export(Request $request)
    {
        $query = Laporan::with('user')->where('status', 'diverifikasi');

        // Apply filters
        if ($request->has('search') && $request->search != '') {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $laporans = $query->orderBy('created_at', 'desc')->get();

        // Create CSV
        $filename = 'laporan-masuk-' . date('Y-m-d-His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Add BOM for Excel
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($handle, [
            'ID',
            'Judul',
            'Deskripsi',
            'Lokasi',
            'Koordinat',
            'Pelapor',
            'Kontak',
            'Tanggal'
        ]);

        // Data
        foreach ($laporans as $laporan) {
            fputcsv($handle, [
                $laporan->id,
                $laporan->judul,
                $laporan->deskripsi,
                $laporan->lokasi,
                $laporan->latitude . ', ' . $laporan->longitude,
                $laporan->user->name,
                $laporan->user->no_hp ?? '-',
                $laporan->created_at->format('d/m/Y H:i')
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Get reports for map view.
     */
    public function getLaporanJson()
    {
        $laporans = Laporan::with('user')
            ->where('status', 'diverifikasi')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($laporan) {
                return [
                    'id' => $laporan->id,
                    'judul' => $laporan->judul,
                    'deskripsi' => $laporan->deskripsi,
                    'lokasi' => $laporan->lokasi,
                    'lat' => (float) $laporan->latitude,
                    'lng' => (float) $laporan->longitude,
                    'pelapor' => $laporan->user->name,
                    'tanggal' => $laporan->created_at->format('d/m/Y H:i'),
                    'foto' => $laporan->foto ? asset('storage/'.$laporan->foto) : null
                ];
            });

        return response()->json($laporans);
    }
    /**
 * Assign report to a specific officer.
 */
public function assignPetugas(Request $request, $id)
{
    $request->validate([
        'petugas_id' => 'required|exists:users,id'
    ]);

    $laporan = Laporan::findOrFail($id);

    // Cek apakah laporan sudah diverifikasi
    if ($laporan->status != 'diverifikasi') {
        return redirect()->back()->with('error', 'Laporan harus diverifikasi terlebih dahulu!');
    }

    // Cek apakah sudah ada penanganan untuk laporan ini
    $existingPenanganan = Penanganan::where('laporan_id', $id)->first();
    if ($existingPenanganan) {
        return redirect()->back()->with('error', 'Laporan ini sudah ditugaskan ke petugas lain!');
    }

    // Buat penanganan baru dengan deskripsi default
    $penanganan = Penanganan::create([
        'laporan_id' => $id,
        'petugas_id' => $request->petugas_id,
        'status' => 'diproses',
        'tanggal_penanganan' => Carbon::now(),
        'deskripsi_penanganan' => 'Penanganan laporan dimulai oleh admin pada ' . Carbon::now()->format('d/m/Y H:i'), // TAMBAHKAN INI!
    ]);

    // Update status laporan
    $laporan->status = 'diproses';
    $laporan->save();

    // Notifikasi ke petugas
    Notifikasi::create([
        'user_id' => $request->petugas_id,
        'judul' => 'Tugas Penanganan Laporan',
        'pesan' => 'Anda ditugaskan untuk menangani laporan: "' . $laporan->judul . '"',
        'tipe' => 'penugasan',
        'reference_id' => $laporan->id
    ]);

    if ($laporan->user_id) {
        Notifikasi::create([
            'user_id' => $laporan->user_id,
            'judul' => 'Laporan Sedang Diproses',
            'pesan' => 'Laporan Anda sedang diproses oleh petugas.',
            'tipe' => 'penanganan',
            'reference_id' => $laporan->id
        ]);
    }

    return redirect()->route('admin.laporan.show', $id)
                    ->with('success', 'Laporan berhasil ditugaskan ke petugas!');
}
}
