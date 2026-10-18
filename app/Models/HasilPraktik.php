<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPraktik extends Model
{
    use HasFactory;

    protected $table = 'hasil_praktik';

    protected $fillable = [
        'user_id',
        'materi_urutan',
        'code',
        'output',
        'error',
        'feedback',
        'rating',
        'status',
        'judul',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSuccess($query)
    {
        return $query->where('status', 'success');
    }

    public function scopeError($query)
    {
        return $query->where('status', 'error');
    }

    public function getRatingFormattedAttribute(): string
    {
        if ($this->rating === null) {
            return 'Belum dinilai';
        }
        $stars = str_repeat('⭐', round($this->rating / 2));
        return $stars . ' ' . $this->rating . '/10';
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            'success' => '✅',
            'error'   => '❌',
            default   => '⏳',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'success' => '#10b981',
            'error'   => '#ef4444',
            default   => '#f59e0b',
        };
    }

    public function getJudulPendekAttribute(): string
    {
        if (empty($this->judul)) {
            return 'Praktik C++';
        }
        return strlen($this->judul) > 30
            ? substr($this->judul, 0, 30) . '...'
            : $this->judul;
    }

    public function hasError(): bool
    {
        return !empty($this->error) || $this->status === 'error';
    }

    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }
}