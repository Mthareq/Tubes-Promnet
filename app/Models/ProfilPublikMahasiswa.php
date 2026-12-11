<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;

class ProfilPublikMahasiswa
{
    /**
     * Ambil profil publik dan seluruh aktivitas terverifikasi milik mahasiswa.
     */
    public static function muat(?string $nim = null): array
    {
        $query = Mahasiswa::query()
            ->with(['pengguna', 'proyek.validasi', 'proyek.dosen', 'organisasi.validasi', 'lomba.validasi', 'lomba.dosen']);

        $mahasiswa = null;
        if ($nim !== null && $nim !== '') {
            $mahasiswa = (clone $query)->where('nim', $nim)->first();
        }

        if (! $mahasiswa && Auth::check()) {
            $mahasiswa = (clone $query)->where('pengguna_id', Auth::id())->first();
        }

        if (! $mahasiswa) {
            $mahasiswa = $query->whereHas('pengguna', fn ($q) => $q->where('status_aktif', true))->first();
        }

        if (! $mahasiswa) {
            return [
                'found' => false,
                'mahasiswa' => null,
                'skills' => [],
                'proyek' => collect(),
                'organisasi' => collect(),
                'lomba' => collect(),
                'total_poin' => 0,
                'total_terverifikasi' => 0,
            ];
        }

        $proyek = $mahasiswa->proyek
            ->filter(fn (Proyek $p) => $p->validasi?->status_dosen === 'disetujui' && (int) $p->validasi?->poin > 0)
            ->values();

        $organisasi = $mahasiswa->organisasi
            ->filter(fn (Organisasi $o) => $o->validasi?->status_dosen === 'disetujui' && (int) $o->validasi?->poin > 0)
            ->values();

        $lomba = $mahasiswa->lomba
            ->filter(fn (Lomba $l) => $l->validasi?->status_dosen === 'disetujui' && (int) $l->validasi?->poin > 0)
            ->values();

        $totalPoin = (int) $proyek->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0))
            + (int) $organisasi->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0))
            + (int) $lomba->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0));

        $skills = is_array($mahasiswa->daftar_keahlian) ? $mahasiswa->daftar_keahlian : [];

        return [
            'found' => true,
            'mahasiswa' => $mahasiswa,
            'skills' => $skills,
            'proyek' => $proyek,
            'organisasi' => $organisasi,
            'lomba' => $lomba,
            'total_poin' => $totalPoin,
            'total_terverifikasi' => $proyek->count() + $organisasi->count() + $lomba->count(),
        ];
    }
}
