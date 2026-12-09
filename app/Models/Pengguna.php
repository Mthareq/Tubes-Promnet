<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';

    protected $fillable = [
        'username',
        'password',
        'email_institusi',
        'peran',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function mahasiswa(): HasOne
    {
        return $this->hasOne(Mahasiswa::class, 'pengguna_id');
    }

    public function dosen(): HasOne
    {
        return $this->hasOne(Dosen::class, 'pengguna_id');
    }

    /**
     * Nama tampilan pengguna berdasarkan profil mahasiswa/dosen atau username.
     */
    public function namaTampilan(): string
    {
        if ($this->peran === 'mahasiswa' && $this->mahasiswa?->nama) {
            return $this->mahasiswa->nama;
        }

        if ($this->peran === 'dosen' && $this->dosen?->nama_lengkap) {
            return $this->dosen->nama_lengkap;
        }

        return $this->username;
    }
}