<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\User;

class NotifikasiService
{
    // ═══════════════════════════════════════════════════════════════
    //  LAPORAN EVENTS
    // ═══════════════════════════════════════════════════════════════

    /**
     * Laporan baru dibuat oleh masyarakat.
     * → Kirim ke semua Admin.
     */
    public static function laporanBaru($laporan): void
    {
        $adminIds = User::where('role', 'admin')->pluck('id')->toArray();

        Notifikasi::kirim(
            $adminIds,
            'Laporan Baru Masuk',
            "Laporan baru dari {$laporan->user->name}: \"{$laporan->judul}\" di lokasi {$laporan->lokasi}.",
            'laporan',
            $laporan->id
        );
    }

    /**
     * Admin memverifikasi laporan.
     * → Kirim ke Masyarakat pelapor.
     */
    public static function laporanDiverifikasi($laporan): void
    {
        if (!$laporan->user_id) {
            return;
        }

        Notifikasi::kirim(
            $laporan->user_id,
            'Laporan Anda Diverifikasi',
            "Laporan \"{$laporan->judul}\" telah diverifikasi oleh admin dan akan segera ditangani.",
            'verifikasi',
            $laporan->id
        );
    }

    /**
     * Admin menolak laporan.
     * → Kirim ke Masyarakat pelapor.
     */
    public static function laporanDitolak($laporan, ?string $alasan = null): void
    {
        if (!$laporan->user_id) {
            return;
        }

        $pesan = "Laporan \"{$laporan->judul}\" Anda ditolak.";
        if ($alasan) {
            $pesan .= " Alasan: {$alasan}.";
        }

        Notifikasi::kirim(
            $laporan->user_id,
            'Laporan Ditolak',
            $pesan,
            'ditolak',
            $laporan->id
        );
    }

    // ═══════════════════════════════════════════════════════════════
    //  PENANGANAN EVENTS
    // ═══════════════════════════════════════════════════════════════

    /**
     * Petugas ditugaskan / laporan mulai diproses.
     * → Kirim ke Masyarakat pelapor.
     * → Kirim ke Petugas yang ditugaskan.
     */
    public static function penangananDitugaskan($penanganan): void
    {
        $laporan = $penanganan->laporan;
        $petugas = $penanganan->petugas; // relasi User role=petugas

        // → Masyarakat
        if ($laporan->user_id) {
            Notifikasi::kirim(
                $laporan->user_id,
                'Laporan Sedang Diproses',
                "Laporan \"{$laporan->judul}\" sedang ditangani oleh Petugas {$petugas->name}.",
                'penanganan',
                $laporan->id
            );
        }

        // → Petugas
        Notifikasi::kirim(
            $petugas->id,
            'Penanganan Baru Ditugaskan',
            "Anda ditugaskan menangani laporan \"{$laporan->judul}\" di {$laporan->lokasi}.",
            'penanganan',
            $penanganan->id
        );
    }

    /**
     * Petugas menyelesaikan penanganan.
     * → Kirim ke Masyarakat pelapor.
     * → Kirim ke semua Admin.
     */
    public static function penangananSelesai($penanganan): void
    {
        $laporan = $penanganan->laporan;
        $petugas = $penanganan->petugas;

        // → Masyarakat
        if ($laporan->user_id) {
            Notifikasi::kirim(
                $laporan->user_id,
                'Laporan Selesai Ditangani',
                "Laporan \"{$laporan->judul}\" telah selesai ditangani oleh Petugas {$petugas->name}. Terima kasih atas laporan Anda!",
                'selesai',
                $laporan->id
            );
        }

        // → Admin
        $adminIds = User::where('role', 'admin')->pluck('id')->toArray();
        Notifikasi::kirim(
            $adminIds,
            'Penanganan Selesai',
            "Petugas {$petugas->name} telah menyelesaikan penanganan laporan \"{$laporan->judul}\".",
            'selesai',
            $laporan->id
        );
    }
}
