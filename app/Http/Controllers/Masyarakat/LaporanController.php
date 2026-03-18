<?php
// app/Http/Controllers/Masyarakat/LaporanController.php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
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
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('laporan-foto', 'public');
            $data['foto'] = $path;
        }

        $laporan = Laporan::create($data);

        // Buat notifikasi untuk admin
        Notifikasi::create([
            'user_id' => 1, // ID admin (asumsi admin ID 1)
            'judul' => 'Laporan Baru',
            'pesan' => 'Laporan baru dari ' . Auth::user()->name,
            'tipe' => 'laporan',
            'reference_id' => $laporan->id
        ]);

        return redirect()->route('masyarakat.laporan.index')
                        ->with('success', 'Laporan berhasil dikirim!');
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
}