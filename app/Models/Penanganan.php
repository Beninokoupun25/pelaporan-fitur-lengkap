<?php
// app/Models/Penanganan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penanganan extends Model
{
    use HasFactory;

    protected $table = 'penanganans';

    protected $fillable = [
        'laporan_id',
        'petugas_id',
        'deskripsi_penanganan',
        'foto_bukti',
        'tanggal_penanganan',
        'status'
    ];

    protected $casts = [
        'tanggal_penanganan' => 'datetime'
    ];

    // Relasi dengan Laporan
    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    // Relasi dengan Petugas (User)
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}