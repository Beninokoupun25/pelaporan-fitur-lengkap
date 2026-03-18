<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Laporan;
use App\Models\Penanganan;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ProfileController extends Controller
{
    /**
     * Halaman utama profil petugas.
     */
    public function index()
    {
        $user = Auth::user();
        $petugasId = $user->id;

        // Statistik penanganan milik petugas
        $statistik = [
            'total'      => Penanganan::where('petugas_id', $petugasId)->count(),
            'diproses'   => Penanganan::where('petugas_id', $petugasId)->where('status', 'diproses')->count(),
            'selesai'    => Penanganan::where('petugas_id', $petugasId)->where('status', 'selesai')->count(),
            'laporan_tersedia' => Laporan::where('status', 'diverifikasi')->count(),
        ];

        // 5 penanganan terbaru milik petugas
        $penanganan_terbaru = Penanganan::with('laporan')
            ->where('petugas_id', $petugasId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('petugas.profile.index', compact('user', 'statistik', 'penanganan_terbaru'));
    }

    /**
     * Form edit profil.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('petugas.profile.edit', compact('user'));
    }

    /**
     * Simpan perubahan profil.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'no_hp'       => 'nullable|string|max:15',
            'alamat'      => 'nullable|string|max:500',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name'   => $request->name,
            'email'  => $request->email,
            'no_hp'  => $request->no_hp,
            'alamat' => $request->alamat,
        ];

        // Handle upload foto
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $path = $request->file('foto_profil')->store('foto-profil/petugas', 'public');
            $data['foto_profil'] = $path;
        }

        $user->update($data);

        // Kirim notifikasi
        Notifikasi::create([
            'user_id' => $user->id,
            'judul'   => 'Profil Diperbarui',
            'pesan'   => 'Data profil Anda berhasil diperbarui.',
            'tipe'    => 'sistem',
        ]);

        return redirect()->route('petugas.profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Form ganti password.
     */
    public function changePasswordForm()
    {
        return view('petugas.profile.change-password');
    }

    /**
     * Proses ganti password.
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password'     => 'required|string|min:8|confirmed',
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'new_password.min'                  => 'Password baru minimal 8 karakter.',
            'new_password.confirmed'            => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Kirim notifikasi
        Notifikasi::create([
            'user_id' => $user->id,
            'judul'   => 'Password Diubah',
            'pesan'   => 'Password akun Anda berhasil diubah. Jika bukan Anda yang melakukan ini, segera hubungi admin.',
            'tipe'    => 'sistem',
        ]);

        return redirect()->route('petugas.profile.index')
            ->with('success', 'Password berhasil diubah!');
    }

    /**
     * Hapus akun petugas.
     */
    public function delete(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ], [
            'password.current_password' => 'Password tidak sesuai.',
        ]);

        $user = Auth::user();

        // Cek apakah masih ada penanganan aktif
        $penangananAktif = Penanganan::where('petugas_id', $user->id)
            ->where('status', 'diproses')
            ->count();

        if ($penangananAktif > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus akun karena masih memiliki penanganan aktif. Selesaikan terlebih dahulu.');
        }

        // Hapus foto profil jika ada
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        Auth::logout();
        $user->delete();

        return redirect()->route('home')
            ->with('success', 'Akun petugas berhasil dihapus.');
    }

    /**
     * Upload foto profil via AJAX.
     */
    public function uploadFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();

        // Hapus foto lama
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto')->store('foto-profil/petugas', 'public');
        $user->foto_profil = $path;
        $user->save();

        return response()->json([
            'success'  => true,
            'message'  => 'Foto profil berhasil diupload.',
            'foto_url' => asset('storage/' . $path),
        ]);
    }

    /**
     * Hapus foto profil via AJAX.
     */
    public function removeFoto()
    {
        $user = Auth::user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
            $user->foto_profil = null;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil dihapus.',
        ]);
    }

    /**
     * Data grafik aktivitas 30 hari terakhir (AJAX).
     */
    public function getActivityChart()
    {
        $user = Auth::user();

        $data = Penanganan::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->where('petugas_id', $user->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return response()->json($data);
    }

    /**
     * Statistik penanganan per bulan (untuk chart).
     */
    public function getMonthlyStats(Request $request)
    {
        $user = Auth::user();
        $tahun = $request->get('tahun', Carbon::now()->year);

        $data = Penanganan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->where('petugas_id', $user->id)
            ->whereYear('created_at', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return response()->json($data);
    }

    /**
     * Ringkasan kinerja petugas.
     */
    public function getRingkasanKinerja()
    {
        $user = Auth::user();
        $petugasId = $user->id;

        $totalPenanganan = Penanganan::where('petugas_id', $petugasId)->count();
        $selesai = Penanganan::where('petugas_id', $petugasId)->where('status', 'selesai')->count();
        
        // Rata-rata waktu penanganan (dalam jam)
        $penangananSelesai = Penanganan::where('petugas_id', $petugasId)
            ->where('status', 'selesai')
            ->get();
        
        $totalJam = 0;
        foreach ($penangananSelesai as $p) {
            $totalJam += $p->created_at->diffInHours($p->updated_at);
        }
        
        $rataWaktu = $penangananSelesai->count() > 0 
            ? round($totalJam / $penangananSelesai->count(), 1) 
            : 0;

        return response()->json([
            'total_penanganan' => $totalPenanganan,
            'selesai' => $selesai,
            'diproses' => Penanganan::where('petugas_id', $petugasId)->where('status', 'diproses')->count(),
            'persentase_keberhasilan' => $totalPenanganan > 0 ? round(($selesai / $totalPenanganan) * 100) : 0,
            'rata_waktu_penanganan' => $rataWaktu . ' jam',
        ]);
    }
}