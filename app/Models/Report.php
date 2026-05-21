<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional, Laravel otomatis pakai 'reports')
     */
    protected $table = 'reports';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'lokasi',
        'bukti_foto',
        'status',
        'tanggapan',
        'admin_id',
        'tanggapan_at',
    ];

    /**
     * Casting tipe data
     */
    protected function casts(): array
    {
        return [
            'tanggapan_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke User (Pelapor)
     * Setiap laporan dimiliki oleh 1 user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Admin (yang menanggapi)
     * Setiap laporan bisa ditanggapi oleh 1 admin
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeBaru($query)
    {
        return $query->where('status', 'baru');
    }

    public function scopeDiproses($query)
    {
        return $query->where('status', 'diproses');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    /**
     * Scope untuk laporan user tertentu
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Helper method cek status
     */
    public function isBaru(): bool
    {
        return $this->status === 'baru';
    }

    public function isDiproses(): bool
    {
        return $this->status === 'diproses';
    }

    public function isSelesai(): bool
    {
        return $this->status === 'selesai';
    }

    /**
     * Helper untuk mendapatkan badge warna status
     */
    public function getStatusBadge(): string
    {
        return match($this->status) {
            'baru' => '<span class="badge bg-warning text-dark">Baru</span>',
            'diproses' => '<span class="badge bg-info">Diproses</span>',
            'selesai' => '<span class="badge bg-success">Selesai</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }

    /**
     * Accessor untuk format tanggal Indonesia
     */
    public function getFormattedCreatedAtAttribute(): string
    {
        return $this->created_at->locale('id')->translatedFormat('d F Y, H:i');
    }

    public function getFormattedTanggapanAtAttribute(): ?string
    {
        return $this->tanggapan_at ? 
               $this->tanggapan_at->locale('id')->translatedFormat('d F Y, H:i') : 
               null;
    }
}