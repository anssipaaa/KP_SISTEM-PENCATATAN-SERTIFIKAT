<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Tambahkan ini untuk relasi

class Sertifikat extends Model
{
    // Mengizinkan kolom-kolom ini diisi data secara massal (mass assignment)
    protected $fillable = [
        'user_id',
        'nama_sertifikat',
        'jenis_kompetensi',
        'nama_penyelenggara',
        'tanggal_terbit',
        'masa_berlaku',
        'file_sertifikat',
        'status_verifikasi',
        'catatan_admin',
    ];

    /**
     * Relasi ke Model User
     * Setiap Sertifikat adalah Milik (belongsTo) seorang User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
