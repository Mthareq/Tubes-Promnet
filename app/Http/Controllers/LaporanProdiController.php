<?php

namespace App\Http\Controllers;

use App\Models\LaporanProdi;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class LaporanProdiController extends Controller
{
    /**
     * Tampilkan halaman Rekapitulasi & Laporan Program Studi.
     */
    public function index(Request $request): View
    {
        $filters = [
            'periode' => trim((string) $request->query('periode', '2026-ganjil')),
            'angkatan' => trim((string) $request->query('angkatan', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'tingkat' => trim((string) $request->query('tingkat', '')),
            'q' => trim((string) $request->query('q', '')),
            'mode' => $request->query('mode') === 'lomba' ? 'lomba' : 'mahasiswa',
        ];

        $data = [
            'angkatanList' => collect(),
            'ringkasan' => [
                'partisipasi_persen' => 0.0,
                'mahasiswa_berpartisipasi' => 0,
                'mahasiswa_aktif' => 0,
                'total_capaian' => 0,
                'total_proyek' => 0,
                'total_org' => 0,
                'total_lomba' => 0,
                'prestasi_nas_int' => 0,
                'total_poin' => 0,
                'rata_rata_poin' => 0.0,
            ],
            'chartAngkatan' => collect(),
            'topMahasiswa' => collect(),
            'rekapRows' => collect(),
            'rekapLomba' => collect(),
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $hasil = LaporanProdi::kumpulkan($filters);

            $data['angkatanList'] = $hasil['angkatanList'];
            $data['ringkasan'] = $hasil['ringkasan'];
            $data['chartAngkatan'] = $hasil['chartAngkatan'];
            $data['topMahasiswa'] = $hasil['topMahasiswa'];
            $data['rekapLomba'] = $hasil['rekapLomba'];

            $page = max(1, (int) $request->query('page', 1));
            $perPage = 10;
            $allRows = $hasil['rekapRows'];

            $data['rekapRows'] = new LengthAwarePaginator(
                $allRows->forPage($page, $perPage)->values(),
                $allRows->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('admin.laporan.index', $data);
    }

    /**
     * Tampilkan form pembuatan / kustomisasi laporan prodi.
     */
    public function create(): View
    {
        return view('admin.laporan.create');
    }

    /**
     * Tampilkan form edit parameter laporan prodi.
     */
    public function edit(Request $request): View
    {
        $filters = [
            'periode' => trim((string) $request->query('periode', '2026-ganjil')),
            'angkatan' => trim((string) $request->query('angkatan', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'tingkat' => trim((string) $request->query('tingkat', '')),
            'judul_laporan' => trim((string) $request->query('judul_laporan', 'Rekapitulasi & Laporan Program Studi')),
        ];

        return view('admin.laporan.edit', compact('filters'));
    }

    /**
     * Ekspor rekapitulasi laporan prodi dalam format CSV (Excel compatible).
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = [
            'periode' => trim((string) $request->query('periode', '2026-ganjil')),
            'angkatan' => trim((string) $request->query('angkatan', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'tingkat' => trim((string) $request->query('tingkat', '')),
            'q' => trim((string) $request->query('q', '')),
        ];

        $rows = collect();
        try {
            DB::connection()->getPdo();
            $rows = LaporanProdi::kumpulkan($filters)['rekapRows'];
        } catch (Throwable) {
            $rows = collect();
        }

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['NIM', 'Nama Mahasiswa', 'Angkatan', 'Proyek', 'Organisasi', 'Lomba & Prestasi', 'Persen Tervalidasi', 'Total Poin']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['nim'],
                    $row['nama'],
                    $row['angkatan'],
                    $row['proyek_count'],
                    $row['organisasi_count'],
                    $row['lomba_count'],
                    $row['persen_validasi'].'%',
                    $row['total_poin'],
                ]);
            }

            fclose($out);
        }, 'rekap-laporan-prodi.csv', ['Content-Type' => 'text/csv']);
    }
}
