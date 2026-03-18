<?php

namespace App\Http\Controllers\Admin;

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
     * Halaman utama profil admin.
     */
    public function index()
    {
        $user = Auth::user();

        // Statistik umum untuk admin
        $statistik = [
            'total_laporan'      => Laporan::count(),
            'laporan_pending'    => Laporan::where('status', 'pending')->count(),
            'laporan_diproses'   => Laporan::whereIn('status', ['diverifikasi', 'diproses'])->count(),
            'laporan_selesai'    => Laporan::where('status', 'selesai')->count(),
            'laporan_ditolak'    => Laporan::where('status', 'ditolak')->count(),
            
            'total_user'         => User::count(),
            'total_masyarakat'   => User::where('role', 'masyarakat')->count(),
            'total_petugas'      => User::where('role', 'petugas')->count(),
            'total_admin'        => User::where('role', 'admin')->count(),
            
            'total_penanganan'   => Penanganan::count(),
            'penanganan_selesai' => Penanganan::where('status', 'selesai')->count(),
            'penanganan_diproses'=> Penanganan::where('status', 'diproses')->count(),
        ];

        // 10 laporan terbaru
        $laporan_terbaru = Laporan::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.profile.index', compact('user', 'statistik', 'laporan_terbaru'));
    }

    /**
     * Form edit profil.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('admin.profile.edit', compact('user'));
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
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.max' => 'Ukuran foto maksimal 2MB.',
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
            $path = $request->file('foto_profil')->store('foto-profil/admin', 'public');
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

        return redirect()->route('admin.profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Form ganti password.
     */
    public function changePasswordForm()
    {
        return view('admin.profile.change-password');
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
            'new_password.required'             => 'Password baru wajib diisi.',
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

        return redirect()->route('admin.profile.index')
            ->with('success', 'Password berhasil diubah!');
    }

    /**
     * Hapus akun admin.
     */
    public function delete(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
            'confirmation' => 'required|accepted'
        ], [
            'password.current_password' => 'Password tidak sesuai.',
            'confirmation.required' => 'Anda harus menyetujui konfirmasi.',
            'confirmation.accepted' => 'Anda harus menyetujui konfirmasi.',
        ]);

        $user = Auth::user();

        // Cek apakah masih ada admin lain (minimal harus ada 1 admin)
        $adminCount = User::where('role', 'admin')->count();
        if ($adminCount <= 1) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus akun admin terakhir. Minimal harus ada 1 admin dalam sistem.');
        }

        // Hapus foto profil jika ada
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        Auth::logout();
        $user->delete();

        return redirect()->route('home')
            ->with('success', 'Akun admin berhasil dihapus.');
    }

    /**
     * Upload foto profil via AJAX.
     */
    public function uploadFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'foto.required' => 'Pilih file foto terlebih dahulu.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $user = Auth::user();

        // Hapus foto lama
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto')->store('foto-profil/admin', 'public');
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

        $data = Laporan::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return response()->json($data);
    }

    /**
     * Statistik laporan per bulan (untuk chart).
     */
    public function getMonthlyStats(Request $request)
    {
        $tahun = $request->get('tahun', Carbon::now()->year);

        $data = Laporan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return response()->json($data);
    }

    /**
     * Ringkasan sistem (AJAX).
     */
    public function getSystemSummary()
    {
        return response()->json([
            'total_laporan' => Laporan::count(),
            'total_user' => User::count(),
            'total_petugas' => User::where('role', 'petugas')->count(),
            'total_penanganan' => Penanganan::count(),
            'laporan_hari_ini' => Laporan::whereDate('created_at', now())->count(),
            'penanganan_hari_ini' => Penanganan::whereDate('created_at', now())->count(),
        ]);
    }

    /**
     * Ekspor data profil (JSON).
     */
    public function export()
    {
        $user = Auth::user();
        
        $data = [
            'admin' => [
                'nama' => $user->name,
                'email' => $user->email,
                'no_hp' => $user->no_hp,
                'alamat' => $user->alamat,
                'tanggal_bergabung' => $user->created_at->format('d/m/Y H:i'),
            ],
            'statistik' => [
                'total_laporan' => Laporan::count(),
                'laporan_pending' => Laporan::where('status', 'pending')->count(),
                'laporan_diproses' => Laporan::whereIn('status', ['diverifikasi', 'diproses'])->count(),
                'laporan_selesai' => Laporan::where('status', 'selesai')->count(),
                'total_user' => User::count(),
                'total_petugas' => User::where('role', 'petugas')->count(),
            ]
        ];

        return response()->json($data);
    }
}