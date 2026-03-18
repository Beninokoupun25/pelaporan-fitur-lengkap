<?php
// app/Http/Controllers/Masyarakat/DashboardController.php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $data = [
            'total_laporan' => Laporan::where('user_id', $user->id)->count(),
            'laporan_pending' => Laporan::where('user_id', $user->id)->where('status', 'pending')->count(),
            'laporan_diproses' => Laporan::where('user_id', $user->id)->whereIn('status', ['diverifikasi', 'diproses'])->count(),
            'laporan_selesai' => Laporan::where('user_id', $user->id)->where('status', 'selesai')->count(),
            'laporan_terbaru' => Laporan::where('user_id', $user->id)->orderBy('created_at', 'desc')->take(5)->get(),
            'notifikasi' => Notifikasi::where('user_id', $user->id)->where('is_read', false)->count()
        ];

        return view('masyarakat.dashboard', $data);
    }
}