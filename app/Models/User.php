<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'no_hp',
        'alamat',
        'foto_profil',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relasi dengan Laporan
    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }

    // Relasi dengan Penanganan (sebagai petugas)
    public function penanganans()
    {
        return $this->hasMany(Penanganan::class, 'petugas_id');
    }

    // Relasi dengan Notifikasi
    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class);
    }

    // Cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPetugas()
    {
        return $this->role === 'petugas';
    }

    public function isMasyarakat()
    {
        return $this->role === 'masyarakat';
    }
}