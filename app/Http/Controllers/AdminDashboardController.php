<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Organisasi;
use App\Models\Proyek;
use App\Models\Validasi;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

/**
 * Dashboard Administrator SIPKPM.
 *
 * Semua angka diambil dari database. Bila tabel belum berisi data (atau
 * koneksi database belum tersedia), nilai dikembalikan 0 / koleksi kosong
 * sehingga tampilan tetap bisa dirender dengan keterangan "Belum ada data".
 *
 * Catatan skema: tabel `validasi` belum punya kolom status_admin.
 * - "Menunggu pengesahan admin" = status_dosen = disetujui DAN poin = 0.
 * - "Terverifikasi & sah"       = status_dosen = disetujui DAN poin > 0.
 */
class AdminDashboardController extends Controller
{
    /** Bobot poin default yang diusulkan saat tombol "Sahkan" ditekan. */
    private const POIN_DEFAULT = 15;

    /**
     * Jenis aktivitas yang masuk ke dalam validasi (morph type).
     */
    private function activityTypes(): array
    {
        return [
            'proyek' => [
                'model' => Proyek::class,
                'kategori' => 'Proyek & Riset',
                'label' => 'Proyek',
                'judul' => 'judul_proyek',
                'kolom_jenis' => 'jenis',
            ],
            'organisasi' => [
                'model' => Organisasi::class,
                'kategori' => 'Keaktifan Organisasi',
                'label' => 'Organisasi',
                'judul' => 'nama_organisasi',
                'kolom_jenis' => 'jabatan',
            ],
            'lomba' => [
                'model' => Lomba::class,
                'kategori' => 'Lomba & Prestasi',
                'label' => 'Lomba',
                'judul' => 'nama_kompetisi',
                'kolom_jenis' => 'tingkat',
            ],
        ];
    }

    /**
     * Kumpulkan seluruh data dashboard dari database.
     */
    private function collectData(Request $request): array
    {
        $filters = [
            'kategori' => trim((string) $request->query('kategori', '')),
            'q' => trim((string) $request->query('q', '')),
        ];

        $data = [
            'totalMahasiswa' => 0,
            'totalDosen' => 0,
            'angkatanAktif' => 0,
            'menungguAdmin' => 0,
            'terverifikasi' => 0,
            'chart' => collect(),
            'angkatan' => collect(),
            'distribusi' => collect(),
            'totalAktivitas' => 0,
            'antrean' => collect(),
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            // Cek koneksi lebih dulu agar halaman tetap tampil bila DB mati.
            DB::connection()->getPdo();

            $data['totalMahasiswa'] = Mahasiswa::whereHas('pengguna', function ($q) {
                $q->where('peran', 'mahasiswa')->where('status_aktif', true);
            })->count();

            $data['totalDosen'] = Dosen::whereHas('pengguna', function ($q) {
                $q->where('peran', 'dosen')->where('status_aktif', true);
            })->count();

            $data['angkatan'] = Mahasiswa::query()
                ->distinct()
                ->orderBy('angkatan')
                ->pluck('angkatan')
                ->values();

            $data['angkatanAktif'] = $data['angkatan']->count();

            $mahasiswa = Mahasiswa::query()
                ->select('id', 'nim', 'nama', 'angkatan')
                ->get()
                ->keyBy('id');

            // Peta aktivitas: "App\Models\Proyek:12" => data aktivitas + mahasiswa.
            $aktivitas = collect();
            foreach ($this->activityTypes() as $slug => $type) {
                $rows = $type['model']::query()
                    ->select('id', 'mahasiswa_id', "{$type['judul']} as judul", "{$type['kolom_jenis']} as jenis")
                    ->get();

                foreach ($rows as $row) {
                    $mhs = $mahasiswa->get($row->mahasiswa_id);
                    $aktivitas->put($type['model'].':'.$row->id, [
                        'kategori' => $slug,
                        'kategori_label' => $type['kategori'],
                        'label' => $type['label'],
                        'judul' => $row->judul,
                        'jenis' => $row->jenis,
                        'nim' => $mhs?->nim ?? '-',
                        'nama' => $mhs?->nama ?? '-',
                        'angkatan' => $mhs?->angkatan ?? '-',
                    ]);
                }
            }

            $validasis = Validasi::query()->orderByDesc('id')->get();

            $chart = [];
            foreach ($data['angkatan'] as $tahun) {
                $chart[(string) $tahun] = [
                    'tahun' => $tahun,
                    'proyek' => 0,
                    'organisasi' => 0,
                    'lomba' => 0,
                    'total' => 0,
                ];
            }

            $distribusi = [
                'proyek' => 0,
                'organisasi' => 0,
                'lomba' => 0,
            ];

            $antrean = collect();

            foreach ($validasis as $validasi) {
                $slug = null;
                $item = null;

                foreach ($this->activityTypes() as $key => $type) {
                    if (class_basename($validasi->validatable_type) === class_basename($type['model'])) {
                        $slug = $key;
                        $item = $aktivitas->get($type['model'].':'.$validasi->validatable_id);
                        break;
                    }
                }

                if ($slug !== null && $item !== null) {
                    $distribusi[$slug]++;

                    $tahun = (string) $item['angkatan'];
                    if (isset($chart[$tahun])) {
                        $chart[$tahun][$slug]++;
                        $chart[$tahun]['total']++;
                    }
                }

                if (in_array($validasi->status_dosen, ['disetujui', 'tidak_perlu'], true) && (int) $validasi->poin === 0) {
                    $data['menungguAdmin']++;

                    $antrean->push([
                        'id' => $validasi->id,
                        'kategori' => $slug ?? 'lainnya',
                        'kategori_label' => $item['kategori_label'] ?? ucfirst($slug ?? 'Aktivitas'),
                        'label' => $item['label'] ?? 'Aktivitas',
                        'nim' => $item['nim'] ?? '-',
                        'nama' => $item['nama'] ?? '-',
                        'judul' => $item['judul'] ?? 'Judul tidak tersedia',
                        'jenis' => $item['jenis'] ?? '-',
                        'file_bukti' => $validasi->file_bukti,
                        'status_dosen' => $validasi->status_dosen,
                        'poin' => self::POIN_DEFAULT,
                    ]);
                } elseif ($validasi->status_dosen === 'disetujui' && (int) $validasi->poin > 0) {
                    $data['terverifikasi']++;
                }
            }

            $data['chart'] = collect(array_values($chart));
            $data['distribusi'] = collect($distribusi);
            $data['totalAktivitas'] = array_sum($distribusi);

            if ($filters['kategori'] !== '' && array_key_exists($filters['kategori'], $distribusi)) {
                $antrean = $antrean->where('kategori', $filters['kategori']);
            }

            if ($filters['q'] !== '') {
                $q = $filters['q'];
                $antrean = $antrean->filter(function ($row) use ($q) {
                    return str_contains(strtolower($row['nama']), strtolower($q))
                        || str_contains(strtolower($row['nim']), strtolower($q))
                        || str_contains(strtolower($row['judul']), strtolower($q));
                });
            }

            $data['antrean'] = $antrean->values();
        } catch (Throwable $e) {
            // Database belum siap: biarkan semua angka 0 dan tabel kosong.
            $data['dbError'] = true;
        }

        return $data;
    }

    /**
     * Halaman dashboard administrator.
     */
    public function index(Request $request): View
    {
        $data = $this->collectData($request);

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $total = $data['antrean']->count();

        $data['antrean'] = new LengthAwarePaginator(
            $data['antrean']->forPage($page, $perPage)->values(),
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.dashboard', $data);
    }

    /**
     * Setujui pengajuan dan tetapkan bobot poin.
     */
    public function sahkan(Validasi $validasi, Request $request)
    {
        $poin = (int) $request->input('poin', self::POIN_DEFAULT);

        $validasi->update([
            'status_dosen' => 'disetujui',
            'poin' => $poin > 0 ? $poin : self::POIN_DEFAULT,
        ]);

        return back()->with('status', 'Pengajuan disahkan dan poin telah ditetapkan.');
    }

    /**
     * Kembalikan pengajuan untuk revisi.
     */
    public function revisi(Validasi $validasi, Request $request)
    {
        $valid = $request->validate([
            'catatan_revisi' => ['required', 'string', 'max:500'],
        ], [
            'catatan_revisi.required' => 'Catatan revisi wajib diisi.',
        ]);

        $validasi->update([
            'status_dosen' => 'revisi',
            'poin' => 0,
            'catatan_revisi' => $valid['catatan_revisi'],
        ]);

        return back()->with('status', 'Pengajuan dikembalikan untuk revisi.');
    }

    /**
     * Ekspor antrean menjadi CSV (bisa dibuka di Excel).
     */
    public function export(Request $request)
    {
        $data = $this->collectData($request);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['NIM', 'Nama Mahasiswa', 'Kategori', 'Judul Aktivitas', 'Status Validasi Dosen', 'Dokumen Bukti', 'Bobot Poin']);

        foreach ($data['antrean'] as $row) {
            fputcsv($handle, [
                $row['nim'],
                $row['nama'],
                $row['kategori_label'],
                $row['judul'],
                $row['status_dosen'],
                $row['file_bukti'],
                $row['poin'],
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-prodi-sipkpm.csv"',
        ]);
    }
}
