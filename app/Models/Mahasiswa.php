<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'pengguna_id',
        'nim',
        'nama',
        'angkatan',
        'bio_headline',
        'daftar_keahlian',
        'kontak',
    ];

    protected $casts = [
        'daftar_keahlian' => 'array',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function proyek(): HasMany
    {
        return $this->hasMany(Proyek::class, 'mahasiswa_id');
    }

    public function organisasi(): HasMany
    {
        return $this->hasMany(Organisasi::class, 'mahasiswa_id');
    }

    public function lomba(): HasMany
    {
        return $this->hasMany(Lomba::class, 'mahasiswa_id');
    }

    /**
     * Hitung total poin dan jumlah aktivitas terverifikasi milik mahasiswa.
     */
    public function ringkasanValidasi(): array
    {
        $aktivitas = collect()
            ->merge($this->proyek)
            ->merge($this->organisasi)
            ->merge($this->lomba);

        $terverifikasi = $aktivitas->filter(fn ($row) => $row->validasi?->status_dosen === 'disetujui');

        return [
            'poin' => (int) $terverifikasi->sum(fn ($row) => (int) ($row->validasi?->poin ?? 0)),
            'terverifikasi' => $terverifikasi->count(),
        ];
    }
}