<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasis';

    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'is_read',
        'tipe',
        'reference_id',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeBelumDibaca($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeSudahDibaca($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ─── Accessors ────────────────────────────────────────────────

    public function getWaktuAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Icon Font Awesome berdasarkan tipe notifikasi.
     */
    public function getIconAttribute(): string
    {
        return match ($this->tipe) {
            'laporan'      => 'fas fa-file-alt',
            'verifikasi'   => 'fas fa-check-double',
            'penanganan'   => 'fas fa-hard-hat',
            'selesai'      => 'fas fa-check-circle',
            'ditolak'      => 'fas fa-times-circle',
            default        => 'fas fa-bell',
        };
    }

    /**
     * Warna badge berdasarkan tipe notifikasi.
     */
    public function getWarnaAttribute(): string
    {
        return match ($this->tipe) {
            'laporan'      => 'primary',
            'verifikasi'   => 'info',
            'penanganan'   => 'warning',
            'selesai'      => 'success',
            'ditolak'      => 'danger',
            default        => 'secondary',
        };
    }

    // ─── Methods ──────────────────────────────────────────────────

    public function tandaiDibaca(): void
    {
        if (!$this->is_read) {
            $this->update(['is_read' => true]);
        }
    }

    // ─── Static Helper ────────────────────────────────────────────

    /**
     * Kirim notifikasi ke satu atau banyak user.
     *
     * @param int|array $userIds
     */
    public static function kirim(
        int|array $userIds,
        string $judul,
        string $pesan,
        string $tipe,
        ?int $referenceId = null
    ): void {
        foreach ((array) $userIds as $userId) {
            self::create([
                'user_id'      => $userId,
                'judul'        => $judul,
                'pesan'        => $pesan,
                'tipe'         => $tipe,
                'reference_id' => $referenceId,
                'is_read'      => false,
            ]);
        }
    }
}