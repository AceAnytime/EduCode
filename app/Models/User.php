<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'materi_selesai',
        'last_login_at',
    ];

    protected $hidden = ['password'];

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
        ];
    }

    // =========================================================
    //  RELASI
    // =========================================================

    /**
     * Relasi ke hasil tes (untuk latihan dan tes)
     */
    public function hasilTes()
    {
        return $this->hasMany(HasilTes::class);
    }

    /**
     * Relasi ke hasil praktik
     */
    public function hasilPraktik()
    {
        return $this->hasMany(HasilPraktik::class);
    }

    // =========================================================
    //  SCOPE / HELPER
    // =========================================================

    /**
     * Cek apakah user adalah siswa
     */
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /**
     * Cek apakah user adalah guru
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Cek apakah user adalah admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Progress materi dalam persen
     */
    public function getProgressMateriAttribute(): int
    {
        $total = 6; // Total materi (sesuaikan dengan jumlah materi)
        return $total > 0 ? round(($this->materi_selesai / $total) * 100) : 0;
    }
}
