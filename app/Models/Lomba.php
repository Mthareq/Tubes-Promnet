<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Lomba extends Model
{
    protected $table = 'lomba';

    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'nama_kompetisi',
        'penyelenggara',
        'tingkat',
        'peringkat_juara',
        'tahun',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function validasi(): MorphOne
    {
        return $this->morphOne(Validasi::class, 'validatable');
    }

    /**
     * Label tingkat kompetisi yang ramah pengguna.
     */
    public function tingkatLabel(): string
    {
        return match ($this->tingkat) {
            'lokal' => 'Tingkat Lokal / Kampus',
            'regional' => 'Tingkat Wilayah',
            'nasional' => 'Tingkat Nasional',
            'internasional' => 'Tingkat Internasional',
            default => ucfirst((string) $this->tingkat),
        };
    }
}