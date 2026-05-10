<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\User;
use App\Models\Notifikasi;
use App\Models\Penanganan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    /**
     * Display a listing of all reports.
     */
    public function index(Request $request)
    {
        $query = Laporan::with('user');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('lokasi', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                  });
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if (in_array($sortBy, ['created_at', 'judul', 'status', 'lokasi'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Statistik untuk filter
        $statistik = [
            'total' => Laporan::count(),
            'pending' => Laporan::where('status', 'pending')->count(),
            'diverifikasi' => Laporan::where('status', 'diverifikasi')->count(),
            'diproses' => Laporan::where('status', 'diproses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
            'ditolak' => Laporan::where('status', 'ditolak')->count(),
        ];

        $laporans = $query->paginate(15)->withQueryString();

        return view('admin.laporan.index', compact('laporans', 'statistik'));
    }

    /**
     * Display the specified report.
     */
    public function show($id)
    {
        $laporan = Laporan::with(['user', 'penanganan', 'penanganan.petugas'])
                         ->findOrFail($id);
        
        // Ambil riwayat penanganan jika ada
        $penanganan = Penanganan::with('petugas')
                               ->where('laporan_id', $id)
                               ->orderBy('created_at', 'desc')
                               ->get();
        
        // Statistik untuk laporan serupa
        $laporanSerupa = Laporan::where('lokasi', 'like', '%' . substr($laporan->lokasi, 0, 20) . '%')
                                ->where('id', '!=', $id)
                                ->limit(5)
                                ->get();

        return view('admin.laporan.show', compact('laporan', 'penanganan', 'laporanSerupa'));
    }

    /**
     * Verify a report (accept or reject).
     */
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diverifikasi,ditolak',
            'catatan_penolakan' => 'required_if:status,ditolak|nullable|string'
        ]);

        $laporan = Laporan::findOrFail($id);
        
        // Cek apakah laporan sudah pernah diverifikasi
        if ($laporan->status != 'pending') {
            return redirect()->back()->with('error', 'Laporan ini sudah pernah diverifikasi sebelumnya!');
        }

        // Update status laporan
        $laporan->status = $request->status;
        
        if ($request->status == 'ditolak') {
            $laporan->catatan_penolakan = $request->catatan_penolakan;
        }
        
        $laporan->save();

        if ($laporan->user_id) {
            Notifikasi::create([
                'user_id' => $laporan->user_id,
                'judul' => 'Laporan ' . ($request->status == 'diverifikasi' ? 'Diverifikasi' : 'Ditolak'),
                'pesan' => $request->status == 'diverifikasi'
                          ? 'Laporan Anda dengan judul "' . $laporan->judul . '" telah diverifikasi dan akan segera diproses oleh petugas.'
                          : 'Laporan Anda dengan judul "' . $laporan->judul . '" ditolak. Alasan: ' . $request->catatan_penolakan,
                'tipe' => 'verifikasi',
                'reference_id' => $laporan->id
            ]);
        }

        // Jika diverifikasi, cari petugas yang tersedia dan kirim notifikasi
        if ($request->status == 'diverifikasi') {
            $petugas = User::where('role', 'petugas')->get();
            
            foreach ($petugas as $p) {
                Notifikasi::create([
                    'user_id' => $p->id,
                    'judul' => 'Laporan Baru Perlu Ditangani',
                    'pesan' => 'Ada laporan baru yang telah diverifikasi: "' . $laporan->judul . '". Silakan segera ditangani.',
                    'tipe' => 'laporan',
                    'reference_id' => $laporan->id
                ]);
            }
        }

        return redirect()->route('admin.laporan.show', $id)
                        ->with('success', 'Status laporan berhasil diperbarui!');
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

        // Buat penanganan baru
        $penanganan = Penanganan::create([
            'laporan_id' => $id,
            'petugas_id' => $request->petugas_id,
            'status' => 'diproses',
            'tanggal_penanganan' => Carbon::now()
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

    /**
     * Get list of available officers.
     */
    public function getPetugasList()
    {
        $petugas = User::where('role', 'petugas')
                       ->select('id', 'name', 'email')
                       ->get();
        
        return response()->json($petugas);
    }

    /**
     * Export reports to Excel/PDF.
     */
    public function export(Request $request)
    {
        // Logika export bisa ditambahkan nanti
        // Bisa menggunakan Maatwebsite\Excel atau DomPDF
        
        return redirect()->back()->with('info', 'Fitur export sedang dalam pengembangan');
    }

    /**
     * Bulk verify multiple reports.
     */
    public function bulkVerify(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'status' => 'required|in:diverifikasi,ditolak'
        ]);

        $ids = $request->ids;
        $status = $request->status;
        $catatan = $request->catatan_penolakan ?? null;

        foreach ($ids as $id) {
            $laporan = Laporan::find($id);
            if ($laporan && $laporan->status == 'pending') {
                $laporan->status = $status;
                if ($status == 'ditolak' && $catatan) {
                    $laporan->catatan_penolakan = $catatan;
                }
                $laporan->save();

                if ($laporan->user_id) {
                    Notifikasi::create([
                        'user_id' => $laporan->user_id,
                        'judul' => 'Laporan ' . ($status == 'diverifikasi' ? 'Diverifikasi' : 'Ditolak'),
                        'pesan' => 'Laporan Anda telah diverifikasi secara massal.',
                        'tipe' => 'verifikasi',
                        'reference_id' => $laporan->id
                    ]);
                }
            }
        }

        return redirect()->route('admin.laporan.index')
                        ->with('success', count($ids) . ' laporan berhasil diverifikasi!');
    }

    /**
     * Delete a report.
     */
    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        
        // Hapus foto jika ada
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }
        
        // Hapus penanganan terkait
        Penanganan::where('laporan_id', $id)->delete();
        
        // Hapus notifikasi terkait
        Notifikasi::where('reference_id', $id)
                  ->where('tipe', 'laporan')
                  ->delete();
        
        $laporan->delete();

        return redirect()->route('admin.laporan.index')
                        ->with('success', 'Laporan berhasil dihapus!');
    }

    /**
     * Get reports data for map.
     */
    public function getLaporanMap()
    {
        $laporans = Laporan::select('id', 'judul', 'deskripsi', 'lokasi', 'latitude', 'longitude', 'status', 'foto', 'created_at')
                          ->whereNotNull('latitude')
                          ->whereNotNull('longitude')
                          ->get()
                          ->map(function($laporan) {
                              return [
                                  'id' => $laporan->id,
                                  'judul' => $laporan->judul,
                                  'deskripsi' => $laporan->deskripsi,
                                  'lokasi' => $laporan->lokasi,
                                  'lat' => (float) $laporan->latitude,
                                  'lng' => (float) $laporan->longitude,
                                  'status' => $laporan->status,
                                  'status_badge' => $this->getStatusBadge($laporan->status),
                                  'foto' => $laporan->foto ? asset('storage/'.$laporan->foto) : null,
                                  'tanggal' => $laporan->created_at->format('d/m/Y H:i')
                              ];
                          });

        return response()->json($laporans);
    }

    /**
     * Get statistics for reports.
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
            'hari_ini' => Laporan::whereDate('created_at', Carbon::today())->count(),
            'minggu_ini' => Laporan::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
            'bulan_ini' => Laporan::whereMonth('created_at', Carbon::now()->month)
                                  ->whereYear('created_at', Carbon::now()->year)
                                  ->count()
        ];

        return response()->json($statistik);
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
    public function bulkDelete(Request $request)
{
    $request->validate([
        'ids' => 'required|array',
        'ids.*' => 'exists:laporans,id'
    ]);

    $ids = $request->ids;
    $count = 0;

    foreach ($ids as $id) {
        $laporan = Laporan::find($id);
        if ($laporan) {
            // Hapus foto jika ada
            if ($laporan->foto) {
                Storage::disk('public')->delete($laporan->foto);
            }
            
            // Hapus penanganan terkait
            Penanganan::where('laporan_id', $id)->delete();
            
            // Hapus notifikasi terkait
            Notifikasi::where('reference_id', $id)
                      ->where('tipe', 'laporan')
                      ->delete();
            
            $laporan->delete();
            $count++;
        }
    }

    return response()->json([
        'success' => true,
        'message' => $count . ' laporan berhasil dihapus!'
    ]);
}
}
