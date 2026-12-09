<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Organisasi extends Model
{
    protected $table = 'organisasi';

    protected $fillable = [
        'mahasiswa_id',
        'nama_organisasi',
        'jabatan',
        'rincian_kontribusi',
        'periode',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
    public function validasi(): MorphOne
    {
        return $this->morphOne(Validasi::class, 'validatable');
    }

    /**
     * Ambil label lingkup dari rincian_kontribusi bila tersimpan dengan prefix "Kategori: ...".
     */
    public function lingkupLabel(): string
    {
        $teks = (string) ($this->rincian_kontribusi ?? '');
        if (preg_match('/^Kategori:\s*(.+)$/m', $teks, $cocok)) {
            return trim($cocok[1]);
        }

        return 'Organisasi & Kepanitiaan';
    }

    /**
     * Ambil rincian kontribusi tanpa baris prefix "Kategori: ...".
     */
    public function kontribusiBersih(): string
    {
        $teks = (string) ($this->rincian_kontribusi ?? '');

        return trim((string) preg_replace('/^Kategori:\s*.+(\r?\n)?/m', '', $teks));
    }
}