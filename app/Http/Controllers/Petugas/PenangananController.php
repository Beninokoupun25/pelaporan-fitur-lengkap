<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Penanganan;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PenangananController extends Controller
{
    /**
     * Display a listing of all handlings by the current officer.
     */
    public function index(Request $request)
    {
        $petugasId = Auth::id();
        
        $query = Penanganan::with(['laporan', 'laporan.user'])
            ->where('petugas_id', $petugasId);

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan pencarian (judul laporan)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('laporan', function($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('lokasi', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if (in_array($sortBy, ['created_at', 'status'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $penanganans = $query->paginate(15)->withQueryString();

        // Statistik untuk header
        $statistik = [
            'total' => Penanganan::where('petugas_id', $petugasId)->count(),
            'diproses' => Penanganan::where('petugas_id', $petugasId)->where('status', 'diproses')->count(),
            'selesai' => Penanganan::where('petugas_id', $petugasId)->where('status', 'selesai')->count(),
        ];

        return view('petugas.penanganan.index', compact('penanganans', 'statistik'));
    }

    /**
     * Show form to create a new handling (start processing a report).
     */
    public function create($laporan_id)
    {
        $laporan = Laporan::with('user')->findOrFail($laporan_id);
        
        // Cek apakah laporan sudah diverifikasi
        if ($laporan->status != 'diverifikasi') {
            return redirect()->route('petugas.laporan.index')
                ->with('error', 'Laporan ini tidak dapat diproses karena statusnya ' . $laporan->status);
        }

        // Cek apakah sudah ada penanganan untuk laporan ini
        $existingPenanganan = Penanganan::where('laporan_id', $laporan_id)->first();
        
        if ($existingPenanganan) {
            return redirect()->route('petugas.penanganan.show', $existingPenanganan->id)
                ->with('info', 'Laporan ini sudah dalam penanganan');
        }

        return view('petugas.penanganan.create', compact('laporan'));
    }

    /**
     * Store a newly created handling (start processing).
     */
    public function store(Request $request, $laporan_id)
    {
        $request->validate([
            'deskripsi_penanganan' => 'required|string|min:10',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg'
        ]);

        $laporan = Laporan::findOrFail($laporan_id);
        
        // Cek lagi status
        if ($laporan->status != 'diverifikasi') {
            return redirect()->route('petugas.laporan.index')
                ->with('error', 'Laporan tidak dapat diproses');
        }

        // Cek double handling
        $existing = Penanganan::where('laporan_id', $laporan_id)->first();
        if ($existing) {
            return redirect()->route('petugas.penanganan.show', $existing->id)
                ->with('info', 'Laporan sudah dalam penanganan');
        }

        // Update status laporan
        $laporan->status = 'diproses';
        $laporan->save();

        $data = [
            'laporan_id' => $laporan_id,
            'petugas_id' => Auth::id(),
            'deskripsi_penanganan' => $request->deskripsi_penanganan,
            'tanggal_penanganan' => Carbon::now(),
            'status' => 'diproses'
        ];

        // Handle foto bukti
        if ($request->hasFile('foto_bukti')) {
            $path = $request->file('foto_bukti')->store('penanganan-foto', 'public');
            $data['foto_bukti'] = $path;
        }

        $penanganan = Penanganan::create($data);

        if ($laporan->user_id) {
            Notifikasi::create([
                'user_id' => $laporan->user_id,
                'judul' => 'Laporan Diproses',
                'pesan' => 'Laporan Anda dengan judul "' . $laporan->judul . '" sedang diproses oleh petugas.',
                'tipe' => 'penanganan',
                'reference_id' => $laporan->id
            ]);
        }

        // Notifikasi ke admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'judul' => 'Penanganan Dimulai',
                'pesan' => 'Petugas ' . Auth::user()->name . ' mulai menangani laporan: ' . $laporan->judul,
                'tipe' => 'penanganan',
                'reference_id' => $laporan->id
            ]);
        }

        return redirect()->route('petugas.penanganan.show', $penanganan->id)
            ->with('success', 'Penanganan laporan berhasil dimulai!');
    }

    /**
     * Display the specified handling.
     */
    public function show($id)
    {
        $penanganan = Penanganan::with(['laporan', 'laporan.user', 'petugas'])
            ->findOrFail($id);

        // Cek kepemilikan
        if ($penanganan->petugas_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke penanganan ini');
        }

        return view('petugas.penanganan.show', compact('penanganan'));
    }

    /**
     * Show form to edit handling.
     */
    public function edit($id)
    {
        $penanganan = Penanganan::with('laporan')->findOrFail($id);

        // Cek kepemilikan
        if ($penanganan->petugas_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke penanganan ini');
        }

        // Cek status
        if ($penanganan->status == 'selesai') {
            return redirect()->route('petugas.penanganan.show', $id)
                ->with('error', 'Penanganan yang sudah selesai tidak dapat diedit');
        }

        return view('petugas.penanganan.edit', compact('penanganan'));
    }

    /**
     * Update the specified handling.
     */
    public function update(Request $request, $id)
    {
        $penanganan = Penanganan::findOrFail($id);

        // Cek kepemilikan
        if ($penanganan->petugas_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke penanganan ini');
        }

        // Cek status
        if ($penanganan->status == 'selesai') {
            return redirect()->route('petugas.penanganan.show', $id)
                ->with('error', 'Penanganan yang sudah selesai tidak dapat diedit');
        }

        $request->validate([
            'deskripsi_penanganan' => 'required|string|min:10',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg'
        ]);

        $data = [
            'deskripsi_penanganan' => $request->deskripsi_penanganan
        ];

        // Handle foto bukti baru
        if ($request->hasFile('foto_bukti')) {
            // Hapus foto lama
            if ($penanganan->foto_bukti) {
                Storage::disk('public')->delete($penanganan->foto_bukti);
            }
            
            $path = $request->file('foto_bukti')->store('penanganan-foto', 'public');
            $data['foto_bukti'] = $path;
        }

        $penanganan->update($data);

        return redirect()->route('petugas.penanganan.show', $id)
            ->with('success', 'Penanganan berhasil diperbarui!');
    }

    /**
     * Mark handling as completed.
     */
    public function selesai(Request $request, $id)
    {
        $penanganan = Penanganan::with('laporan')->findOrFail($id);

        // Cek kepemilikan
        if ($penanganan->petugas_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke penanganan ini');
        }

        // Cek status
        if ($penanganan->status == 'selesai') {
            return redirect()->route('petugas.penanganan.show', $id)
                ->with('error', 'Penanganan ini sudah selesai');
        }

        $request->validate([
            'deskripsi_penanganan' => 'required|string|min:10',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg'
        ]);

        // Update status penanganan
        $penanganan->status = 'selesai';
        $penanganan->deskripsi_penanganan = $request->deskripsi_penanganan;
        
        // Handle foto bukti jika ada
        if ($request->hasFile('foto_bukti')) {
            // Hapus foto lama jika ada
            if ($penanganan->foto_bukti) {
                Storage::disk('public')->delete($penanganan->foto_bukti);
            }
            
            $path = $request->file('foto_bukti')->store('penanganan-foto', 'public');
            $penanganan->foto_bukti = $path;
        }
        
        $penanganan->save();

        // Update status laporan
        $laporan = Laporan::find($penanganan->laporan_id);
        $laporan->status = 'selesai';
        $laporan->save();

        if ($laporan->user_id) {
            Notifikasi::create([
                'user_id' => $laporan->user_id,
                'judul' => 'Laporan Selesai',
                'pesan' => 'Laporan Anda dengan judul "' . $laporan->judul . '" telah selesai ditangani. Terima kasih atas partisipasinya!',
                'tipe' => 'penanganan',
                'reference_id' => $laporan->id
            ]);
        }

        // Notifikasi ke admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'judul' => 'Penanganan Selesai',
                'pesan' => 'Petugas ' . Auth::user()->name . ' telah menyelesaikan laporan: ' . $laporan->judul,
                'tipe' => 'penanganan',
                'reference_id' => $laporan->id
            ]);
        }

        return redirect()->route('petugas.penanganan.show', $id)
            ->with('success', 'Penanganan berhasil diselesaikan!');
    }

    /**
     * Get handling statistics for the officer.
     */
    public function getStatistik()
    {
        $petugasId = Auth::id();
        
        $statistik = [
            'total' => Penanganan::where('petugas_id', $petugasId)->count(),
            'diproses' => Penanganan::where('petugas_id', $petugasId)->where('status', 'diproses')->count(),
            'selesai' => Penanganan::where('petugas_id', $petugasId)->where('status', 'selesai')->count(),
            'bulan_ini' => Penanganan::where('petugas_id', $petugasId)
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
            'minggu_ini' => Penanganan::where('petugas_id', $petugasId)
                ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->count(),
            'hari_ini' => Penanganan::where('petugas_id', $petugasId)
                ->whereDate('created_at', Carbon::today())
                ->count(),
        ];

        return response()->json($statistik);
    }

    /**
     * Export handling data.
     */
    public function export(Request $request)
    {
        $petugasId = Auth::id();
        
        $query = Penanganan::with(['laporan', 'laporan.user'])
            ->where('petugas_id', $petugasId);

        // Apply filters
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $penanganans = $query->orderBy('created_at', 'desc')->get();

        // Create CSV
        $filename = 'penanganan-' . date('Y-m-d-His') . '.csv';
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
            'Judul Laporan',
            'Lokasi',
            'Pelapor',
            'Status',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Deskripsi'
        ]);

        // Data
        foreach ($penanganans as $p) {
            fputcsv($handle, [
                $p->id,
                $p->laporan->judul,
                $p->laporan->lokasi,
                $p->laporan->user->name,
                $p->status == 'diproses' ? 'Diproses' : 'Selesai',
                $p->created_at->format('d/m/Y H:i'),
                $p->status == 'selesai' ? $p->updated_at->format('d/m/Y H:i') : '-',
                $p->deskripsi_penanganan ?? '-'
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Get handling data for charts.
     */
    public function getChartData(Request $request)
    {
        $petugasId = Auth::id();
        $tahun = $request->get('tahun', Carbon::now()->year);
        
        $data = Penanganan::select(
                \DB::raw('MONTH(created_at) as bulan'),
                \DB::raw('COUNT(*) as total'),
                \DB::raw('SUM(CASE WHEN status = "selesai" THEN 1 ELSE 0 END) as selesai')
            )
            ->where('petugas_id', $petugasId)
            ->whereYear('created_at', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return response()->json($data);
    }
}
