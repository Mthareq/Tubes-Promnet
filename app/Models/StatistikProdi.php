<?php

namespace App\Models;

use Illuminate\Support\Collection;

class StatistikProdi
{
    /**
     * Kumpulkan statistik & capaian publik Program Studi Pendidikan Ilmu Komputer.
     */
    public static function kumpulkan(array $filters): array
    {
        $mahasiswaAll = Mahasiswa::query()
            ->whereHas('pengguna', fn ($q) => $q->where('peran', 'mahasiswa')->where('status_aktif', true))
            ->with(['proyek.validasi', 'organisasi.validasi', 'lomba.validasi'])
            ->get();

        $totalDosenProdi = Dosen::whereHas('pengguna', fn ($q) => $q->where('peran', 'dosen')->where('status_aktif', true))->count();

        $proyekValid = collect();
        $orgValid = collect();
        $lombaValid = collect();
        $skillCounts = [];

        $mahasiswaBerkontribusi = 0;

        foreach ($mahasiswaAll as $mhs) {
            $skills = is_array($mhs->daftar_keahlian) ? $mhs->daftar_keahlian : [];
            foreach ($skills as $s) {
                $clean = trim((string) $s);
                if ($clean !== '') {
                    $skillCounts[$clean] = ($skillCounts[$clean] ?? 0) + 1;
                }
            }

            $pValid = self::filterPeriode(
                $mhs->proyek->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0),
                $filters['periode']
            );
            $oValid = self::filterPeriode(
                $mhs->organisasi->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0),
                $filters['periode']
            );
            $lValid = self::filterPeriode(
                $mhs->lomba->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0),
                $filters['periode']
            );

            if ($pValid->count() + $oValid->count() + $lValid->count() > 0) {
                $mahasiswaBerkontribusi++;
            }

            $proyekValid = $proyekValid->merge($pValid->map(fn ($r) => ['item' => $r, 'mhs' => $mhs]));
            $orgValid = $orgValid->merge($oValid->map(fn ($r) => ['item' => $r, 'mhs' => $mhs]));
            $lombaValid = $lombaValid->merge($lValid->map(fn ($r) => ['item' => $r, 'mhs' => $mhs]));
        }

        $totalMahasiswa = $mahasiswaAll->count();
        $partisipasiPersen = $totalMahasiswa > 0
            ? round(($mahasiswaBerkontribusi / $totalMahasiswa) * 100, 1)
            : 0.0;

        $totalProyek = $proyekValid->count();
        $totalOrg = $orgValid->count();
        $totalLomba = $lombaValid->count();
        $totalCapaian = $totalProyek + $totalOrg + $totalLomba;

        $prestasiNasInt = $lombaValid->filter(fn ($e) => in_array($e['item']->tingkat, ['nasional', 'internasional'], true))->count();

        // Pertumbuhan capaian per angkatan/tahun
        $chartAngkatan = $mahasiswaAll
            ->groupBy('angkatan')
            ->sortKeys()
            ->map(function (Collection $group, $angkatan) use ($filters): array {
                $p = 0;
                $o = 0;
                $l = 0;
                foreach ($group as $mhs) {
                    $p += self::filterPeriode($mhs->proyek->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0), $filters['periode'])->count();
                    $o += self::filterPeriode($mhs->organisasi->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0), $filters['periode'])->count();
                    $l += self::filterPeriode($mhs->lomba->filter(fn ($r) => $r->validasi?->status_dosen === 'disetujui' && (int) $r->validasi?->poin > 0), $filters['periode'])->count();
                }

                return [
                    'tahun' => $angkatan,
                    'proyek' => $p,
                    'organisasi' => $o,
                    'lomba' => $l,
                ];
            })
            ->values();

        // Proporsi tingkat kompetisi & prestasi
        $tingkatCounts = [
            'internasional' => $lombaValid->filter(fn ($e) => $e['item']->tingkat === 'internasional')->count(),
            'nasional' => $lombaValid->filter(fn ($e) => $e['item']->tingkat === 'nasional')->count(),
            'regional' => $lombaValid->filter(fn ($e) => $e['item']->tingkat === 'regional')->count(),
            'lokal' => $lombaValid->filter(fn ($e) => $e['item']->tingkat === 'lokal')->count(),
        ];

        // Pemetaan keahlian terpopuler (top 5)
        arsort($skillCounts);
        $topSkills = collect(array_slice($skillCounts, 0, 5, true))
            ->map(fn (int $jumlah, string $nama) => ['nama' => $nama, 'jumlah' => $jumlah])
            ->values();

        // Sebaran keaktifan organisasi & kepanitiaan
        $sebaranOrg = [
            'kemakom' => $orgValid->filter(fn ($e) => str_contains(mb_strtolower($e['item']->lingkupLabel()), 'kemakom'))->count(),
            'ukm' => $orgValid->filter(fn ($e) => str_contains(mb_strtolower($e['item']->lingkupLabel()), 'ukm'))->count(),
            'kepanitiaan' => $orgValid->filter(fn ($e) => str_contains(mb_strtolower($e['item']->lingkupLabel()), 'kepanitiaan'))->count(),
            'eksternal' => $orgValid->filter(fn ($e) => str_contains(mb_strtolower($e['item']->lingkupLabel()), 'eksternal'))->count(),
        ];

        // 3 Prestasi & Karya Terbaru yang Baru Saja Terverifikasi
        $terbaru = collect()
            ->merge($lombaValid->map(fn ($e) => [
                'jenis' => 'lomba',
                'judul' => ($e['item']->peringkat_juara ? $e['item']->peringkat_juara.' ' : '').$e['item']->nama_kompetisi,
                'sub' => $e['mhs']->nama.' (Angkatan '.$e['mhs']->angkatan.')',
                'nim' => $e['mhs']->nim,
                'waktu' => $e['item']->validasi?->updated_at,
            ]))
            ->merge($proyekValid->map(fn ($e) => [
                'jenis' => 'proyek',
                'judul' => $e['item']->judul_proyek,
                'sub' => $e['mhs']->nama.' (Angkatan '.$e['mhs']->angkatan.')',
                'nim' => $e['mhs']->nim,
                'waktu' => $e['item']->validasi?->updated_at,
            ]))
            ->sortByDesc('waktu')
            ->take(3)
            ->values();

        return [
            'stats' => [
                'total_capaian' => $totalCapaian,
                'partisipasi_persen' => $partisipasiPersen,
                'mahasiswa_aktif' => $totalMahasiswa,
                'mahasiswa_berkontribusi' => $mahasiswaBerkontribusi,
                'total_lomba' => $totalLomba,
                'prestasi_nas_int' => $prestasiNasInt,
                'total_proyek' => $totalProyek,
                'total_dosen' => $totalDosenProdi,
            ],
            'chartAngkatan' => $chartAngkatan,
            'tingkatCounts' => $tingkatCounts,
            'topSkills' => $topSkills,
            'sebaranOrg' => $sebaranOrg,
            'terbaru' => $terbaru,
        ];
    }

    /**
     * Saring koleksi aktivitas berdasarkan periode tahun akademik jika dipilih.
     */
    private static function filterPeriode(Collection $items, string $periode): Collection
    {
        if ($periode === '' || $periode === 'semua') {
            return $items;
        }

        $tahunTarget = str_starts_with($periode, '2026') ? 2026 : 2025;

        return $items->filter(function ($row) use ($tahunTarget): bool {
            // Organisasi memiliki kolom string `periode` (mis. '2025/2026', '2025', '2026/2027')
            if (isset($row->periode) && is_string($row->periode) && trim($row->periode) !== '') {
                $p = trim($row->periode);
                if ($tahunTarget === 2025) {
                    return str_contains($p, '2025/2026') || $p === '2025';
                }

                return str_contains($p, '2026/2027') || $p === '2026';
            }

            // Lomba memiliki kolom integer `tahun`
            if (isset($row->tahun) && $row->tahun !== null) {
                return (int) $row->tahun === $tahunTarget;
            }

            // Proyek menggunakan tanggal validasi / pembuatan berdasarkan tahun akademik (Sep - Agu)
            $tanggal = $row->validasi?->updated_at ?? $row->created_at;
            if (! $tanggal) {
                return false;
            }

            $tahun = (int) $tanggal->year;
            $bulan = (int) $tanggal->month;
            $tahunAkademikMulai = $bulan >= 9 ? $tahun : $tahun - 1;

            return $tahunAkademikMulai === $tahunTarget;
        });
    }
}
