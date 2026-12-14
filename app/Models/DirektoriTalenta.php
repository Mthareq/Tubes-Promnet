<?php

namespace App\Models;

use Illuminate\Support\Collection;

class DirektoriTalenta
{
    /**
     * Kumpulkan data talenta mahasiswa terverifikasi untuk beranda publik.
     */
    public static function kumpulkan(array $filters): array
    {
        $mahasiswaAll = Mahasiswa::query()
            ->whereHas('pengguna', fn ($q) => $q->where('status_aktif', true))
            ->with(['pengguna', 'proyek.validasi', 'organisasi.validasi', 'lomba.validasi'])
            ->get();

        $angkatanList = $mahasiswaAll
            ->pluck('angkatan')
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $skillCounts = [];
        $cards = $mahasiswaAll->map(function (Mahasiswa $mhs) use (&$skillCounts): array {
            $skills = is_array($mhs->daftar_keahlian) ? $mhs->daftar_keahlian : [];
            foreach ($skills as $s) {
                $clean = trim((string) $s);
                if ($clean !== '') {
                    $skillCounts[$clean] = ($skillCounts[$clean] ?? 0) + 1;
                }
            }

            $proyekValid = $mhs->proyek->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0);
            $orgValid = $mhs->organisasi->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0);
            $lombaValid = $mhs->lomba->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0);

            $totalPoin = (int) $proyekValid->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0))
                + (int) $orgValid->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0))
                + (int) $lombaValid->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0));

            $terverifikasiTotal = $proyekValid->count() + $orgValid->count() + $lombaValid->count();

            return [
                'id' => $mhs->id,
                'nim' => $mhs->nim,
                'nama' => $mhs->nama,
                'angkatan' => $mhs->angkatan,
                'headline' => $mhs->bio_headline ?: 'Mahasiswa Pendidikan Ilmu Komputer',
                'skills' => $skills,
                'foto_profil' => $mhs->fotoProfilUrl(),
                'banner_profil' => $mhs->bannerProfilUrl(),
                'proyek_count' => $proyekValid->count(),
                'organisasi_count' => $orgValid->count(),
                'lomba_count' => $lombaValid->count(),
                'terverifikasi_total' => $terverifikasiTotal,
                'total_poin' => $totalPoin,
            ];
        });

        arsort($skillCounts);
        $skillPopuler = collect(array_keys(array_slice($skillCounts, 0, 8, true)));

        $stats = [
            'total_talenta' => $cards->count(),
            'total_terverifikasi' => $cards->sum('terverifikasi_total'),
            'total_prestasi' => $cards->sum('lomba_count'),
            'total_poin' => $cards->sum('total_poin'),
        ];

        $filtered = $cards->filter(function (array $row) use ($filters): bool {
            if ($filters['angkatan'] !== '' && (string) $row['angkatan'] !== (string) $filters['angkatan']) {
                return false;
            }

            $selectedSkills = $filters['keahlian_list'] ?? collect(explode(',', (string) ($filters['keahlian'] ?? '')))
                ->map(fn ($s) => trim((string) $s))
                ->filter()
                ->values()
                ->all();

            if (! empty($selectedSkills)) {
                $targetSkills = collect($selectedSkills)->map(fn ($s) => mb_strtolower((string) $s));
                $rowSkills = collect($row['skills'])->map(fn ($s) => mb_strtolower((string) $s));
                if ($rowSkills->intersect($targetSkills)->isEmpty()) {
                    return false;
                }
            }

            if ($filters['kategori'] === 'proyek' && $row['proyek_count'] === 0) {
                return false;
            } elseif ($filters['kategori'] === 'organisasi' && $row['organisasi_count'] === 0) {
                return false;
            } elseif ($filters['kategori'] === 'lomba' && $row['lomba_count'] === 0) {
                return false;
            }

            if ($filters['q'] !== '') {
                $q = mb_strtolower($filters['q']);
                $skillsText = mb_strtolower(implode(' ', $row['skills']));
                $match = str_contains(mb_strtolower($row['nama']), $q)
                    || str_contains(mb_strtolower((string) $row['nim']), $q)
                    || str_contains(mb_strtolower($row['headline']), $q)
                    || str_contains($skillsText, $q);
                if (! $match) {
                    return false;
                }
            }

            return true;
        });

        $sorted = match ($filters['sort']) {
            'terverifikasi_desc' => $filtered->sortByDesc('terverifikasi_total'),
            'nama_asc' => $filtered->sortBy('nama'),
            'angkatan_desc' => $filtered->sortByDesc('angkatan'),
            default => $filtered->sortByDesc('total_poin'),
        };

        return [
            'stats' => $stats,
            'angkatanList' => $angkatanList,
            'skillPopuler' => $skillPopuler,
            'talenta' => $sorted->values(),
        ];
    }
}
