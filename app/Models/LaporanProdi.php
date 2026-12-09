<?php

namespace App\Models;

use Illuminate\Support\Collection;

class LaporanProdi
{
    /**
     * Kumpulkan seluruh data rekapitulasi program studi berdasarkan filter.
     */
    public static function kumpulkan(array $filters): array
    {
        $mahasiswaAll = Mahasiswa::query()
            ->with(['pengguna', 'proyek.validasi', 'organisasi.validasi', 'lomba.validasi'])
            ->get();

        $angkatanList = $mahasiswaAll
            ->pluck('angkatan')
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        // Filter mahasiswa berdasarkan angkatan & kata kunci pencarian
        $filteredMahasiswa = $mahasiswaAll->filter(function (Mahasiswa $mhs) use ($filters): bool {
            if ($filters['angkatan'] !== '' && (string) $mhs->angkatan !== (string) $filters['angkatan']) {
                return false;
            }

            if ($filters['q'] !== '') {
                $q = mb_strtolower($filters['q']);
                $match = str_contains(mb_strtolower((string) $mhs->nim), $q)
                    || str_contains(mb_strtolower((string) $mhs->nama), $q);
                if (! $match) {
                    return false;
                }
            }

            return true;
        })->values();

        // Hitung capaian terverifikasi per mahasiswa
        $rekapRows = $filteredMahasiswa->map(function (Mahasiswa $mhs) use ($filters): array {
            $proyek = self::filterTerverifikasi($mhs->proyek, $filters, 'proyek');
            $organisasi = self::filterTerverifikasi($mhs->organisasi, $filters, 'organisasi');
            $lomba = self::filterTerverifikasi($mhs->lomba, $filters, 'lomba');

            $totalAktivitas = $mhs->proyek->count() + $mhs->organisasi->count() + $mhs->lomba->count();
            $terverifikasiCount = $proyek->count() + $organisasi->count() + $lomba->count();

            $poinProyek = (int) $proyek->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0));
            $poinOrg = (int) $organisasi->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0));
            $poinLomba = (int) $lomba->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0));
            $totalPoin = $poinProyek + $poinOrg + $poinLomba;

            $persenValidasi = $totalAktivitas > 0
                ? (int) round(($terverifikasiCount / $totalAktivitas) * 100)
                : 0;

            return [
                'id' => $mhs->id,
                'nim' => $mhs->nim,
                'nama' => $mhs->nama,
                'angkatan' => $mhs->angkatan,
                'proyek_count' => $proyek->count(),
                'organisasi_count' => $organisasi->count(),
                'lomba_count' => $lomba->count(),
                'terverifikasi_count' => $terverifikasiCount,
                'persen_validasi' => $persenValidasi,
                'total_poin' => $totalPoin,
                'aktif' => (bool) ($mhs->pengguna?->status_aktif ?? false),
            ];
        });

        // Ringkasan eksekutif
        $mahasiswaAktif = $rekapRows->where('aktif', true)->count();
        $mahasiswaBerpartisipasi = $rekapRows->where('terverifikasi_count', '>', 0)->count();
        $partisipasiPersen = $mahasiswaAktif > 0
            ? round(($mahasiswaBerpartisipasi / $mahasiswaAktif) * 100, 1)
            : 0.0;

        $totalProyek = $rekapRows->sum('proyek_count');
        $totalOrg = $rekapRows->sum('organisasi_count');
        $totalLomba = $rekapRows->sum('lomba_count');
        $totalCapaian = $totalProyek + $totalOrg + $totalLomba;

        $prestasiNasInt = $filteredMahasiswa->sum(function (Mahasiswa $mhs): int {
            return $mhs->lomba->filter(function ($l): bool {
                $tingkat = mb_strtolower((string) ($l->tingkat ?? ''));

                return $l->validasi?->status_dosen === 'disetujui'
                    && (str_contains($tingkat, 'nasional') || str_contains($tingkat, 'internasional'));
            })->count();
        });

        $totalAkumulasiPoin = $rekapRows->sum('total_poin');
        $rataRataPoin = $rekapRows->count() > 0
            ? round($totalAkumulasiPoin / $rekapRows->count(), 1)
            : 0.0;

        // Perbandingan capaian per angkatan (untuk grouped bar chart)
        $chartAngkatan = $rekapRows
            ->groupBy('angkatan')
            ->sortKeys()
            ->map(function (Collection $group, $angkatan): array {
                return [
                    'angkatan' => $angkatan,
                    'proyek' => $group->sum('proyek_count'),
                    'organisasi' => $group->sum('organisasi_count'),
                    'lomba' => $group->sum('lomba_count'),
                ];
            })
            ->values();

        // Top 5 mahasiswa paling aktif & berprestasi
        $topMahasiswa = $rekapRows
            ->sortByDesc('total_poin')
            ->take(5)
            ->values();

        // Rekap per kategori tingkat lomba (untuk tab "Rekap per Kategori Lomba")
        $rekapLomba = $filteredMahasiswa
            ->flatMap(fn (Mahasiswa $mhs) => $mhs->lomba)
            ->filter(fn ($l) => $l->validasi?->status_dosen === 'disetujui')
            ->groupBy(fn ($l) => $l->tingkat ?: 'Lainnya')
            ->map(function (Collection $items, string $tingkat): array {
                return [
                    'tingkat' => $tingkat,
                    'jumlah' => $items->count(),
                    'total_poin' => (int) $items->sum(fn ($l) => (int) ($l->validasi?->poin ?? 0)),
                ];
            })
            ->sortByDesc('jumlah')
            ->values();

        return [
            'angkatanList' => $angkatanList,
            'ringkasan' => [
                'partisipasi_persen' => $partisipasiPersen,
                'mahasiswa_berpartisipasi' => $mahasiswaBerpartisipasi,
                'mahasiswa_aktif' => $mahasiswaAktif,
                'total_capaian' => $totalCapaian,
                'total_proyek' => $totalProyek,
                'total_org' => $totalOrg,
                'total_lomba' => $totalLomba,
                'prestasi_nas_int' => $prestasiNasInt,
                'total_poin' => $totalAkumulasiPoin,
                'rata_rata_poin' => $rataRataPoin,
            ],
            'chartAngkatan' => $chartAngkatan,
            'topMahasiswa' => $topMahasiswa,
            'rekapRows' => $rekapRows->sortByDesc('total_poin')->values(),
            'rekapLomba' => $rekapLomba,
        ];
    }

    /**
     * Saring koleksi aktivitas yang sudah disetujui dan sesuai filter kategori/tingkat.
     */
    private static function filterTerverifikasi(Collection $items, array $filters, string $slug): Collection
    {
        if ($filters['kategori'] !== '' && $filters['kategori'] !== $slug) {
            return collect();
        }

        return $items->filter(function ($row) use ($filters, $slug): bool {
            if ($row->validasi?->status_dosen !== 'disetujui') {
                return false;
            }

            if ($slug === 'lomba' && $filters['tingkat'] !== '') {
                $tingkat = mb_strtolower((string) ($row->tingkat ?? ''));
                if ($filters['tingkat'] === 'nasional_internasional') {
                    return str_contains($tingkat, 'nasional') || str_contains($tingkat, 'internasional');
                }

                return str_contains($tingkat, mb_strtolower($filters['tingkat']));
            }

            return true;
        });
    }
}
