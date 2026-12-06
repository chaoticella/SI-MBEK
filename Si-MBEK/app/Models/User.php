<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status_aktif' => 'boolean',
        ];
    }

    /**
     * Pemilik: akses baca penuh (dashboard, laporan, daftar data) + kelola akun.
     */
    public function isPemilik(): bool
    {
        return strtolower($this->role ?? '') === 'pemilik';
    }

    /**
     * Pegawai: akses operasional (create/update/delete data peternakan).
     */
    public function isPegawai(): bool
    {
        return strtolower($this->role ?? '') === 'pegawai';
    }

    /**
     * Alias lama agar tidak memecahkan kode yang belum diperbarui.
     */
    public function isPengelola(): bool
    {
        return $this->isPemilik();
    }

    /**
     * Human-readable role label.
     */
    public function getRoleLabelAttribute(): string
    {
        return match (strtolower($this->role ?? '')) {
            'pemilik' => 'Pemilik',
            'pegawai' => 'Pegawai',
            default => ucfirst($this->role ?? '-'),
        };
    }

    public function kondisiFisik(): HasMany
    {
        return $this->hasMany(KondisiFisik::class, 'id_user', 'id_user');
    }

    public function penyakit(): HasMany
    {
        return $this->hasMany(Penyakit::class, 'id_user', 'id_user');
    }

    public function perkawinan(): HasMany
    {
        return $this->hasMany(Perkawinan::class, 'id_user', 'id_user');
    }
}
