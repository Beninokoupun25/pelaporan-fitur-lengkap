<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Laporan;
use App\Models\Penanganan;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;

class UserController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filter berdasarkan role
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        // Filter berdasarkan status verifikasi email
        if ($request->has('verified') && $request->verified != '') {
            if ($request->verified == 'verified') {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        // Filter berdasarkan status aktif (jika kolom is_active ada)
        if (Schema::hasColumn('users', 'is_active')) {
            if ($request->has('active') && $request->active != '') {
                $query->where('is_active', $request->active == 'active' ? 1 : 0);
            }
        }

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', '%' . $search . '%')
                  ->orWhere('alamat', 'like', '%' . $search . '%');
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if (in_array($sortBy, ['name', 'email', 'role', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Statistik untuk filter
        $statistik = [
            'total' => User::count(),
            'masyarakat' => User::where('role', 'masyarakat')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'unverified' => User::whereNull('email_verified_at')->count(),
        ];

        // Tambah statistik aktif jika kolom ada
        if (Schema::hasColumn('users', 'is_active')) {
            $statistik['active'] = User::where('is_active', 1)->count();
            $statistik['inactive'] = User::where('is_active', 0)->count();
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.user.index', compact('users', 'statistik'));
    }

    /**
     * Show form for creating new user.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:masyarakat,petugas,admin',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'email_verified' => 'boolean'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ];

        // Handle email verification
        if ($request->has('email_verified') && $request->email_verified) {
            $data['email_verified_at'] = now();
        }

        // Set default active jika kolom ada
        if (Schema::hasColumn('users', 'is_active')) {
            $data['is_active'] = true;
        }

        // Handle foto profil
        if ($request->hasFile('foto_profil')) {
            $path = $request->file('foto_profil')->store('foto-profil', 'public');
            $data['foto_profil'] = $path;
        }

        $user = User::create($data);

        // Buat notifikasi
        Notifikasi::create([
            'user_id' => $user->id,
            'judul' => 'Selamat Datang di SIPEDULI',
            'pesan' => 'Akun Anda telah berhasil dibuat oleh Admin. Selamat bergabung!',
            'tipe' => 'sistem'
        ]);

        // Notifikasi untuk admin
        Notifikasi::create([
            'user_id' => auth()->id(),
            'judul' => 'User Baru Ditambahkan',
            'pesan' => 'User ' . $user->name . ' (' . $user->role . ') berhasil ditambahkan.',
            'tipe' => 'sistem'
        ]);

        return redirect()->route('admin.user.index')
                        ->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = User::with(['laporans', 'penanganans', 'notifikasis' => function($q) {
            $q->orderBy('created_at', 'desc')->limit(10);
        }])->findOrFail($id);

        // Statistik user
        $statistik = [
            'total_laporan' => Laporan::where('user_id', $id)->count(),
            'laporan_pending' => Laporan::where('user_id', $id)->where('status', 'pending')->count(),
            'laporan_diverifikasi' => Laporan::where('user_id', $id)->where('status', 'diverifikasi')->count(),
            'laporan_diproses' => Laporan::where('user_id', $id)->where('status', 'diproses')->count(),
            'laporan_selesai' => Laporan::where('user_id', $id)->where('status', 'selesai')->count(),
            'laporan_ditolak' => Laporan::where('user_id', $id)->where('status', 'ditolak')->count(),
            
            // Untuk petugas
            'total_penanganan' => Penanganan::where('petugas_id', $id)->count(),
            'penanganan_selesai' => Penanganan::where('petugas_id', $id)->where('status', 'selesai')->count(),
            'penanganan_diproses' => Penanganan::where('petugas_id', $id)->where('status', 'diproses')->count(),
        ];

        // Laporan terbaru user
        $laporan_terbaru = Laporan::where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Penanganan terbaru (jika petugas)
        $penanganan_terbaru = Penanganan::with('laporan')
            ->where('petugas_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.user.show', compact('user', 'statistik', 'laporan_terbaru', 'penanganan_terbaru'));
    }

    /**
     * Show form for editing user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:masyarakat,petugas,admin',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
            'email_verified' => 'boolean'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ];

        // Handle email verification
        if ($request->has('email_verified')) {
            if ($request->email_verified && !$user->email_verified_at) {
                $data['email_verified_at'] = now();
            } elseif (!$request->email_verified && $user->email_verified_at) {
                $data['email_verified_at'] = null;
            }
        }

        // Handle password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle foto profil
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            
            $path = $request->file('foto_profil')->store('foto-profil', 'public');
            $data['foto_profil'] = $path;
        }

        $user->update($data);

        // Notifikasi perubahan
        Notifikasi::create([
            'user_id' => $user->id,
            'judul' => 'Data Akun Diperbarui',
            'pesan' => 'Data akun Anda telah diperbarui oleh Admin.',
            'tipe' => 'sistem'
        ]);

        return redirect()->route('admin.user.index')
                        ->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Remove the specified user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Cegah penghapusan admin utama
        if ($user->email == 'admin@sampah.com') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus admin utama!'
            ], 400);
        }

        // Cek apakah user memiliki relasi
        if ($user->laporans()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak dapat dihapus karena masih memiliki laporan!'
            ], 400);
        }

        if ($user->penanganans()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak dapat dihapus karena masih memiliki penanganan!'
            ], 400);
        }

        // Hapus foto profil
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        // Hapus notifikasi user
        Notifikasi::where('user_id', $id)->delete();

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus!'
        ]);
    }

    /**
     * Bulk delete users.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id'
        ]);

        $ids = $request->ids;
        $count = 0;
        $errors = [];

        foreach ($ids as $id) {
            $user = User::find($id);
            
            // Skip admin utama
            if ($user->email == 'admin@sampah.com') {
                $errors[] = 'User ' . $user->name . ' adalah admin utama dan tidak dapat dihapus';
                continue;
            }

            // Cek relasi
            if ($user->laporans()->count() > 0 || $user->penanganans()->count() > 0) {
                $errors[] = 'User ' . $user->name . ' masih memiliki data terkait';
                continue;
            }

            // Hapus foto profil
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            // Hapus notifikasi
            Notifikasi::where('user_id', $id)->delete();

            $user->delete();
            $count++;
        }

        $message = $count . ' user berhasil dihapus!';
        if (!empty($errors)) {
            $message .= ' ' . implode(', ', $errors);
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Verify user email.
     */
    public function verifyEmail($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->email_verified_at) {
            return response()->json([
                'success' => false,
                'message' => 'Email user sudah terverifikasi!'
            ]);
        }

        $user->email_verified_at = now();
        $user->save();

        // Notifikasi
        Notifikasi::create([
            'user_id' => $user->id,
            'judul' => 'Email Terverifikasi',
            'pesan' => 'Selamat! Email Anda telah diverifikasi oleh Admin.',
            'tipe' => 'sistem'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Email user berhasil diverifikasi!'
        ]);
    }

    /**
     * Reset user password.
     */
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        
        // Generate password random (8 karakter)
        $newPassword = $this->generateRandomPassword();
        $user->password = Hash::make($newPassword);
        $user->save();

        // Notifikasi
        Notifikasi::create([
            'user_id' => $user->id,
            'judul' => 'Password Direset',
            'pesan' => 'Password Anda telah direset oleh Admin. Password baru: ' . $newPassword . '. Segera ganti password Anda setelah login.',
            'tipe' => 'sistem'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password user berhasil direset! Password baru: ' . $newPassword
        ]);
    }

    /**
     * Generate random password.
     */
    private function generateRandomPassword($length = 8)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    /**
     * Export users to Excel/CSV.
     */
    public function export(Request $request)
    {
        $query = User::query();

        // Apply filters
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        $users = $query->get();

        // Create CSV
        $filename = 'users-' . date('Y-m-d') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Add headers
        fputcsv($handle, ['ID', 'Nama', 'Email', 'Role', 'No. HP', 'Alamat', 'Status Verifikasi', 'Tanggal Daftar']);

        // Add data
        foreach ($users as $user) {
            fputcsv($handle, [
                $user->id,
                $user->name,
                $user->email,
                ucfirst($user->role),
                $user->no_hp ?? '-',
                $user->alamat ?? '-',
                $user->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi',
                $user->created_at->format('d/m/Y H:i')
            ]);
        }

        fclose($handle);
        exit;
    }
}