<?php
// app/Models/Laporan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'lokasi',
        'latitude',
        'longitude',
        'foto',
        'status',
        'catatan_penolakan',
        'tanggal_laporan'
    ];

    protected $casts = [
        'tanggal_laporan' => 'datetime'
    ];

    // Relasi dengan User (pelapor)
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Masyarakat Umum',
            'email' => '-',
            'no_hp' => null,
            'alamat' => '-',
        ]);
    }

    // Relasi dengan Penanganan
    public function penanganan()
    {
        return $this->hasOne(Penanganan::class);
    }

    // Accessor untuk status dalam Bahasa Indonesia
    public function getStatusIndonesiaAttribute()
    {
        $status = [
            'pending' => 'Menunggu Verifikasi',
            'diverifikasi' => 'Terverifikasi',
            'ditolak' => 'Ditolak',
            'diproses' => 'Sedang Diproses',
            'selesai' => 'Selesai'
        ];

        return $status[$this->status] ?? $this->status;
    }

    // Scope untuk filter
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Accessor untuk tanggal_verifikasi (menggunakan created_at sebagai alternatif)
    public function getTanggalVerifikasiAttribute()
    {
        if ($this->status === 'diverifikasi' || $this->status === 'diproses' || $this->status === 'selesai') {
            return $this->created_at;
        }
        return null;
    }
}
