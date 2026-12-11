<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'pengguna_id',
        'nip',
        'nama_lengkap',
        'no_telepon',
        'jabatan',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function proyek(): HasMany
    {
        return $this->hasMany(Proyek::class, 'dosen_id');
    }

    public function lomba(): HasMany
    {
        return $this->hasMany(Lomba::class, 'dosen_id');
    }

    /**
     * Hitung jumlah aktivitas tervalidasi dan menunggu milik dosen.
     */
    public function ringkasanValidasi(): array
    {
        $aktivitas = collect()
            ->merge($this->proyek)
            ->merge($this->lomba);

        return [
            'tervalidasi' => $aktivitas->filter(fn ($row) => $row->validasi?->status_dosen === 'disetujui')->count(),
            'menunggu' => $aktivitas->filter(fn ($row) => ($row->validasi?->status_dosen ?? 'menunggu') === 'menunggu')->count(),
        ];
    }
}