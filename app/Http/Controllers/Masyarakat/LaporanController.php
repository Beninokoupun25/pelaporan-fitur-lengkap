<?php
// app/Http/Controllers/Masyarakat/LaporanController.php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class LaporanController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('masyarakat.laporan.create');
        }

        $laporans = Laporan::where('user_id', Auth::id())
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);
        
        return view('masyarakat.laporan.index', compact('laporans'));
    }

    public function create()
    {
        return view('masyarakat.laporan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string|min:20|max:500',
            'lokasi' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:10240'
        ]);

        $data = $request->only(['judul', 'deskripsi', 'lokasi', 'latitude', 'longitude']);
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->compressAndStorePhoto($request->file('foto'), 'laporan-foto');
        }

        $laporan = Laporan::create($data);

        $pelapor = Auth::check() ? Auth::user()->name : 'Masyarakat Umum';

        User::where('role', 'admin')->get()->each(function ($admin) use ($laporan, $pelapor) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'judul' => 'Laporan Baru',
                'pesan' => 'Laporan baru dari ' . $pelapor,
                'tipe' => 'laporan',
                'reference_id' => $laporan->id
            ]);
        });

        $redirectRoute = Auth::check() ? 'masyarakat.laporan.index' : 'masyarakat.laporan.create';

        return redirect()->route($redirectRoute)
                        ->with('success', 'Laporan berhasil dikirim! Admin akan memverifikasi laporan Anda.');
    }

    public function show($id)
    {
        $laporan = Laporan::where('user_id', Auth::id())
                          ->where('id', $id)
                          ->firstOrFail();
        
        return view('masyarakat.laporan.show', compact('laporan'));
    }

    public function getLaporanJson()
    {
        $laporans = Laporan::where('user_id', Auth::id())->get();
        return response()->json($laporans);
    }

    public function cancel($id)
    {
        $laporan = Laporan::where('user_id', Auth::id())
                          ->where('id', $id)
                          ->where('status', 'pending')
                          ->firstOrFail();

        // Hapus foto jika ada
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }

        // Hapus notifikasi terkait laporan ini
        Notifikasi::where('tipe', 'laporan')->where('reference_id', $laporan->id)->delete();

        $laporan->delete();

        return redirect()->route('masyarakat.laporan.index')
                        ->with('success', 'Laporan berhasil dibatalkan dan dihapus.');
    }

    public function track($id)
    {
        $laporan = Laporan::with(['penanganan', 'penanganan.petugas'])
                          ->where('user_id', Auth::id())
                          ->where('id', $id)
                          ->firstOrFail();
        
        // Memeriksa apakah view track.blade.php tersedia
        if (view()->exists('masyarakat.laporan.track')) {
            return view('masyarakat.laporan.track', compact('laporan'));
        }

        // Jika tidak ada view khusus track, arahkan ke halaman show
        return redirect()->route('masyarakat.laporan.show', $id)
                         ->with('info', 'Status tracking dapat dilihat di halaman detail laporan.');
    }

    private function compressAndStorePhoto(UploadedFile $file, string $directory): string
    {
        if (!function_exists('imagecreatetruecolor')) {
            return $file->store($directory, 'public');
        }

        $imageInfo = getimagesize($file->getRealPath());
        if (!$imageInfo) {
            return $file->store($directory, 'public');
        }

        [$width, $height] = $imageInfo;
        $mime = $imageInfo['mime'] ?? '';

        $source = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($file->getRealPath()),
            'image/png' => imagecreatefrompng($file->getRealPath()),
            default => null,
        };

        if (!$source) {
            return $file->store($directory, 'public');
        }

        $maxWidth = 1280;
        $maxHeight = 1280;
        $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
        $newWidth = (int) round($width * $ratio);
        $newHeight = (int) round($height * $ratio);

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $filename = $directory . '/' . uniqid('laporan_', true) . '.jpg';
        $absolutePath = Storage::disk('public')->path($filename);

        if (!is_dir(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0755, true);
        }

        imagejpeg($canvas, $absolutePath, 75);
        imagedestroy($source);
        imagedestroy($canvas);

        return $filename;
    }
}
