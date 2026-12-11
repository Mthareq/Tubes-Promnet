<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Validasi extends Model
{
    protected $table = 'validasi';

    protected $fillable = [
        'validatable_type',
        'validatable_id',
        'file_bukti',
        'status_dosen',
        'catatan_revisi',
        'poin',
    ];

    protected $casts = [
        'poin' => 'integer',
    ];

    public function validatable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Slug kategori aktivitas berdasarkan morph type.
     */
    public function kategoriSlug(): string
    {
        return match ($this->validatable_type) {
            Proyek::class => 'proyek',
            Organisasi::class => 'organisasi',
            Lomba::class => 'lomba',
            default => 'lainnya',
        };
    }

    /**
     * Label kategori yang ramah pengguna.
     */
    public function kategoriLabel(): string
    {
        return match ($this->validatable_type) {
            Proyek::class => 'Proyek Riset / Karya',
            Organisasi::class => 'Organisasi',
            Lomba::class => 'Lomba & Prestasi',
            default => 'Aktivitas',
        };
    }

    /**
     * Judul aktivitas dari model terhubung.
     */
    public function judulAktivitas(): string
    {
        $item = $this->validatable;
        if (! $item) {
            return '-';
        }

        return match ($this->validatable_type) {
            Proyek::class => (string) ($item->judul_proyek ?? '-'),
            Organisasi::class => (string) ($item->nama_organisasi ?? '-'),
            Lomba::class => (string) ($item->nama_kompetisi ?? '-'),
            default => '-',
        };
    }

    /**
     * Pedoman bobot poin default per kategori.
     */
    public static function pedomanBobotPoin(): array
    {
        return [
            ['kategori' => 'Lomba & Prestasi (Internasional)', 'poin' => 30],
            ['kategori' => 'Lomba & Prestasi (Nasional)', 'poin' => 20],
            ['kategori' => 'Proyek Riset / Inovasi Terapan', 'poin' => 15],
            ['kategori' => 'Organisasi & Kepanitiaan (Pengurus Inti)', 'poin' => 15],
            ['kategori' => 'Organisasi & Kepanitiaan (Anggota Aktif)', 'poin' => 10],
        ];
    }

    /**
     * Status pipeline dari sudut pandang mahasiswa.
     */
    public function statusPipeline(): string
    {
        if ($this->status_dosen === 'revisi') {
            return 'revisi';
        }

        if ($this->status_dosen === 'disetujui' && (int) $this->poin > 0) {
            return 'terverifikasi';
        }

        if ($this->status_dosen === 'disetujui' || $this->status_dosen === 'tidak_perlu') {
            return 'menunggu_admin';
        }

        return 'menunggu_dosen';
    }
}