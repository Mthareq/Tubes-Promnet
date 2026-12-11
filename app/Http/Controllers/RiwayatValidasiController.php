<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\RiwayatValidasi;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class RiwayatValidasiController extends Controller
{
    /**
     * Tampilkan halaman Riwayat & Rekap Mahasiswa Tervalidasi untuk dosen validator.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'periode' => trim((string) $request->query('periode', '2026-ganjil')),
            'status' => trim((string) $request->query('status', '')),
            'mode' => $request->query('mode') === 'mahasiswa' ? 'mahasiswa' : 'aktivitas',
        ];

        $data = [
            'stats' => [
                'total_aktivitas' => 0,
                'total_proyek' => 0,
                'penelitian_count' => 0,
                'pengabdian_count' => 0,
                'total_lomba' => 0,
                'total_mahasiswa' => 0,
            ],
            'aktivitas' => collect(),
            'rekapMahasiswa' => collect(),
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $dosen = Dosen::query()->where('pengguna_id', Auth::id())->first();
            $hasil = RiwayatValidasi::kumpulkan($dosen, $filters);

            $data['stats'] = $hasil['stats'];
            $data['rekapMahasiswa'] = $hasil['rekapMahasiswa'];

            $page = max(1, (int) $request->query('page', 1));
            $perPage = 10;
            $all = $hasil['aktivitas'];

            $data['aktivitas'] = new LengthAwarePaginator(
                $all->forPage($page, $perPage)->values(),
                $all->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('dosen.verifikasi.index', $data);
    }

    /**
     * Ekspor riwayat bimbingan & validasi dosen ke format CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'status' => trim((string) $request->query('status', '')),
        ];

        $rows = collect();
        try {
            DB::connection()->getPdo();
            $dosen = Dosen::query()->where('pengguna_id', Auth::id())->first();
            $rows = RiwayatValidasi::kumpulkan($dosen, $filters)['aktivitas'];
        } catch (Throwable) {
            $rows = collect();
        }

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['NIM', 'Mahasiswa', 'Angkatan', 'Kategori', 'Judul Aktivitas', 'Peran/Capaian', 'Status Akhir', 'Poin']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['mahasiswa_nim'],
                    $row['mahasiswa_nama'],
                    $row['mahasiswa_angkatan'],
                    $row['kategori_label'],
                    $row['judul'],
                    $row['peran'],
                    $row['status_akhir'] === 'terverifikasi' ? 'Terverifikasi' : 'Disetujui Dosen (Menunggu Admin)',
                    $row['poin'],
                ]);
            }

            fclose($out);
        }, 'riwayat-validasi-dosen.csv', ['Content-Type' => 'text/csv']);
    }
}
