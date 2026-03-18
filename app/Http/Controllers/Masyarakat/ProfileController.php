<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Halaman utama profil masyarakat.
     */
    public function index()
    {
        $user = Auth::user();

        // Statistik laporan milik user
        $statistik = [
            'total'      => Laporan::where('user_id', $user->id)->count(),
            'pending'    => Laporan::where('user_id', $user->id)->where('status', 'pending')->count(),
            'diproses'   => Laporan::where('user_id', $user->id)->whereIn('status', ['diverifikasi', 'diproses'])->count(),
            'selesai'    => Laporan::where('user_id', $user->id)->where('status', 'selesai')->count(),
            'ditolak'    => Laporan::where('user_id', $user->id)->where('status', 'ditolak')->count(),
        ];

        // 5 laporan terbaru milik user
        $laporan_terbaru = Laporan::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('masyarakat.profile.index', compact('user', 'statistik', 'laporan_terbaru'));
    }

    /**
     * Form edit profil.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('masyarakat.profile.edit', compact('user'));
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
            $path = $request->file('foto_profil')->store('foto-profil', 'public');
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

        return redirect()->route('masyarakat.profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Form ganti password.
     */
    public function changePasswordForm()
    {
        return view('masyarakat.profile.change-password');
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

        return redirect()->route('masyarakat.profile.index')
            ->with('success', 'Password berhasil diubah!');
    }

    /**
     * Hapus akun masyarakat.
     */
    public function delete(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ], [
            'password.current_password' => 'Password tidak sesuai.',
        ]);

        $user = Auth::user();

        // Hapus foto profil jika ada
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        Auth::logout();
        $user->delete();

        return redirect()->route('home')
            ->with('success', 'Akun Anda berhasil dihapus.');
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

        $path = $request->file('foto')->store('foto-profil', 'public');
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
            ->where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return response()->json($data);
    }
}