<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

// Tambahkan ini untuk relasi

// Kolom yang dapat diisi massal
#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'fakultas',
    'foto_profil',
    'nim_nip',
    'tempat_lahir',
    'tanggal_lahir',
    'jenis_kelamin',
    'program_studi',
    'no_hp',
    'alamat',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
        ];
    }

    /**
     * Aksesor URL Foto Profil
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_profil && Storage::disk('public')->exists($this->foto_profil)) {
            return asset('storage/'.$this->foto_profil);
        }

        return null;
    }

    /**
     * Relasi ke Model Sertifikat
     * Satu User (mahasiswa/dosen) memiliki Banyak (hasMany) Sertifikat
     */
    public function sertifikats(): HasMany
    {
        return $this->hasMany(Sertifikat::class);
    }
}
