<?php

namespace App\Models;

use Illuminate\Support\Collection;

class RiwayatValidasi
{
    /**
     * Kumpulkan riwayat aktivitas tervalidasi milik dosen validator.
     */
    public static function kumpulkan(?Dosen $dosen, array $filters): array
    {
        $proyekQuery = Proyek::query()->with(['mahasiswa', 'validasi']);
        $lombaQuery = Lomba::query()->with(['mahasiswa', 'validasi']);

        if ($dosen) {
            $proyekQuery->where('dosen_id', $dosen->id);
            $lombaQuery->where('dosen_id', $dosen->id);
        }

        $proyekTervalidasi = $proyekQuery->get()
            ->filter(fn (Proyek $p) => $p->validasi?->status_dosen === 'disetujui');

        $lombaTervalidasi = $lombaQuery->get()
            ->filter(fn (Lomba $l) => $l->validasi?->status_dosen === 'disetujui');

        $semua = collect();

        foreach ($proyekTervalidasi as $p) {
            $poin = (int) ($p->validasi?->poin ?? 0);
            $semua->push([
                'id' => 'proyek-'.$p->id,
                'mahasiswa_id' => $p->mahasiswa_id,
                'mahasiswa_nama' => $p->mahasiswa?->nama ?? '-',
                'mahasiswa_nim' => $p->mahasiswa?->nim ?? '-',
                'mahasiswa_angkatan' => $p->mahasiswa?->angkatan ?? '-',
                'slug' => 'proyek',
                'sub_jenis' => $p->jenis,
                'kategori_label' => $p->jenisLabel(),
                'judul' => $p->judul_proyek,
                'peran' => $p->peran,
                'tanggal' => $p->validasi?->updated_at,
                'poin' => $poin,
                'status_akhir' => $poin > 0 ? 'terverifikasi' : 'menunggu_admin',
                'file_bukti' => $p->validasi?->file_bukti ?? '',
            ]);
        }

        foreach ($lombaTervalidasi as $l) {
            $poin = (int) ($l->validasi?->poin ?? 0);
            $semua->push([
                'id' => 'lomba-'.$l->id,
                'mahasiswa_id' => $l->mahasiswa_id,
                'mahasiswa_nama' => $l->mahasiswa?->nama ?? '-',
                'mahasiswa_nim' => $l->mahasiswa?->nim ?? '-',
                'mahasiswa_angkatan' => $l->mahasiswa?->angkatan ?? '-',
                'slug' => 'lomba',
                'sub_jenis' => $l->tingkat,
                'kategori_label' => 'Lomba & Prestasi',
                'judul' => $l->nama_kompetisi,
                'peran' => $l->peringkat_juara ?: '-',
                'tanggal' => $l->validasi?->updated_at,
                'poin' => $poin,
                'status_akhir' => $poin > 0 ? 'terverifikasi' : 'menunggu_admin',
                'file_bukti' => $l->validasi?->file_bukti ?? '',
            ]);
        }

        $semua = $semua->sortByDesc('tanggal')->values();

        // Statistik 4 kartu ringkasan
        $stats = [
            'total_aktivitas' => $semua->count(),
            'total_proyek' => $proyekTervalidasi->count(),
            'penelitian_count' => $proyekTervalidasi->where('jenis', 'penelitian')->count(),
            'pengabdian_count' => $proyekTervalidasi->where('jenis', 'pengabdian')->count(),
            'total_lomba' => $lombaTervalidasi->count(),
            'total_mahasiswa' => $semua->pluck('mahasiswa_id')->filter()->unique()->count(),
        ];

        // Terapkan filter
        $filtered = $semua->filter(function (array $row) use ($filters): bool {
            if ($filters['kategori'] !== '' && $row['slug'] !== $filters['kategori']) {
                return false;
            }

            if ($filters['status'] !== '' && $row['status_akhir'] !== $filters['status']) {
                return false;
            }

            if ($filters['q'] !== '') {
                $q = mb_strtolower($filters['q']);
                $match = str_contains(mb_strtolower($row['mahasiswa_nama']), $q)
                    || str_contains(mb_strtolower((string) $row['mahasiswa_nim']), $q)
                    || str_contains(mb_strtolower($row['judul']), $q);
                if (! $match) {
                    return false;
                }
            }

            return true;
        })->values();

        // Rekap per mahasiswa
        $rekapMahasiswa = $filtered
            ->groupBy('mahasiswa_id')
            ->map(function (Collection $group): array {
                $first = $group->first();

                return [
                    'mahasiswa_nama' => $first['mahasiswa_nama'],
                    'mahasiswa_nim' => $first['mahasiswa_nim'],
                    'mahasiswa_angkatan' => $first['mahasiswa_angkatan'],
                    'proyek_count' => $group->where('slug', 'proyek')->count(),
                    'lomba_count' => $group->where('slug', 'lomba')->count(),
                    'total_aktivitas' => $group->count(),
                    'total_poin' => (int) $group->sum('poin'),
                ];
            })
            ->sortByDesc('total_poin')
            ->values();

        return [
            'stats' => $stats,
            'aktivitas' => $filtered,
            'rekapMahasiswa' => $rekapMahasiswa,
        ];
    }
}
