<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\Organisasi;
use App\Models\Proyek;
use App\Models\Validasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ValidasiPoinController extends Controller
{
    /**
     * Tampilkan halaman Validasi Administratif & Poin Keaktifan (split-view antrean + inspector).
     */
    public function index(Request $request): View
    {
        $filters = [
            'tab' => in_array($request->query('tab'), ['menunggu', 'revisi', 'terverifikasi', 'semua'], true)
                ? (string) $request->query('tab')
                : 'menunggu',
            'q' => trim((string) $request->query('q', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
            'status_dosen' => trim((string) $request->query('status_dosen', '')),
            'selected' => (int) $request->query('selected', 0),
        ];

        $data = [
            'items' => collect(),
            'selectedItem' => null,
            'counts' => [
                'menunggu_admin' => 0,
                'disetujui_dosen' => 0,
                'mandiri_organisasi' => 0,
                'terverifikasi_bulan_ini' => 0,
                'revisi' => 0,
                'terverifikasi_total' => 0,
            ],
            'pedoman' => Validasi::pedomanBobotPoin(),
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $all = Validasi::query()
                ->with(['validatable'])
                ->latest('updated_at')
                ->get();

            // Muat relasi mahasiswa & dosen secara ringkas agar tidak N+1
            $dosenMap = Dosen::query()->pluck('nama_lengkap', 'id');

            $enriched = $all->map(function (Validasi $v) use ($dosenMap): ?array {
                $target = $v->validatable;
                if (! $target) {
                    return null;
                }

                $target->loadMissing('mahasiswa');
                $mhs = $target->mahasiswa;

                $statusAdmin = match (true) {
                    $v->status_dosen === 'revisi' => 'revisi',
                    $v->status_dosen === 'disetujui' && $v->poin > 0 => 'terverifikasi',
                    default => 'menunggu',
                };

                $dosenNama = null;
                if (isset($target->dosen_id) && $target->dosen_id) {
                    $dosenNama = $dosenMap->get($target->dosen_id);
                }

                return [
                    'id' => $v->id,
                    'model' => $v,
                    'kategori_slug' => $v->kategoriSlug(),
                    'kategori_label' => $v->kategoriLabel(),
                    'judul' => $v->judulAktivitas(),
                    'mahasiswa_nama' => $mhs?->nama ?? '-',
                    'mahasiswa_nim' => $mhs?->nim ?? '-',
                    'status_dosen' => $v->status_dosen,
                    'status_admin' => $statusAdmin,
                    'dosen_nama' => $dosenNama,
                    'file_bukti' => $v->file_bukti,
                    'catatan_revisi' => $v->catatan_revisi,
                    'poin' => (int) $v->poin,
                    'updated_at' => $v->updated_at,
                ];
            })->filter()->values();

            $bulanIni = Carbon::now()->startOfMonth();

            $data['counts'] = [
                'menunggu_admin' => $enriched->where('status_admin', 'menunggu')->count(),
                'disetujui_dosen' => $enriched->where('status_admin', 'menunggu')->where('status_dosen', 'disetujui')->count(),
                'mandiri_organisasi' => $enriched->where('status_admin', 'menunggu')->where('kategori_slug', 'organisasi')->count(),
                'terverifikasi_bulan_ini' => $enriched
                    ->where('status_admin', 'terverifikasi')
                    ->filter(fn ($row) => $row['updated_at'] && $row['updated_at']->gte($bulanIni))
                    ->count(),
                'revisi' => $enriched->where('status_admin', 'revisi')->count(),
                'terverifikasi_total' => $enriched->where('status_admin', 'terverifikasi')->count(),
            ];

            $filtered = $this->applyFilters($enriched, $filters);
            $data['items'] = $filtered;

            $data['selectedItem'] = $filters['selected'] > 0
                ? ($filtered->firstWhere('id', $filters['selected']) ?? $filtered->first())
                : $filtered->first();
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('admin.validasi.index', $data);
    }

    /**
     * Sahkan pengajuan dan tetapkan bobot poin keaktifan.
     */
    public function sahkan(Request $request, Validasi $validasi): RedirectResponse
    {
        $validated = $request->validate([
            'poin' => ['required', 'integer', 'min:1', 'max:500'],
            'catatan_revisi' => ['nullable', 'string', 'max:1000'],
        ], [
            'poin.required' => 'Bobot poin keaktifan wajib diisi.',
            'poin.min' => 'Bobot poin minimal 1.',
        ]);

        $validasi->update([
            'status_dosen' => $validasi->status_dosen === 'tidak_perlu' ? 'disetujui' : 'disetujui',
            'poin' => (int) $validated['poin'],
            'catatan_revisi' => $validated['catatan_revisi'] ?? $validasi->catatan_revisi,
        ]);

        return redirect()
            ->route('admin.validasi', $request->only('tab', 'q', 'kategori', 'status_dosen'))
            ->with('status', 'Pengajuan berhasil disahkan dengan bobot '.$validated['poin'].' poin.');
    }

    /**
     * Kembalikan pengajuan untuk revisi mahasiswa.
     */
    public function revisi(Request $request, Validasi $validasi): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_revisi' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_revisi.required' => 'Tuliskan alasan atau catatan revisi untuk mahasiswa.',
        ]);

        $validasi->update([
            'status_dosen' => 'revisi',
            'poin' => 0,
            'catatan_revisi' => $validated['catatan_revisi'],
        ]);

        return redirect()
            ->route('admin.validasi', $request->only('tab', 'q', 'kategori', 'status_dosen'))
            ->with('status', 'Pengajuan dikembalikan ke mahasiswa untuk revisi.');
    }

    /**
     * Ekspor log validasi & poin keaktifan dalam format CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $rows = Validasi::query()
            ->with(['validatable'])
            ->latest('updated_at')
            ->get();

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'NIM', 'Mahasiswa', 'Kategori', 'Judul Aktivitas', 'Status Dosen', 'Poin', 'Catatan', 'Diperbarui']);

            foreach ($rows as $v) {
                $target = $v->validatable;
                if (! $target) {
                    continue;
                }
                $target->loadMissing('mahasiswa');

                fputcsv($out, [
                    $v->id,
                    $target->mahasiswa?->nim ?? '-',
                    $target->mahasiswa?->nama ?? '-',
                    $v->kategoriLabel(),
                    $v->judulAktivitas(),
                    $v->status_dosen,
                    $v->poin,
                    $v->catatan_revisi ?? '-',
                    $v->updated_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }

            fclose($out);
        }, 'log-validasi-poin-keaktifan.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Terapkan filter tab, pencarian, kategori, dan status dosen.
     */
    private function applyFilters($collection, array $filters)
    {
        if ($filters['tab'] !== 'semua') {
            $collection = $collection->where('status_admin', $filters['tab']);
        }

        if ($filters['kategori'] !== '') {
            $collection = $collection->where('kategori_slug', $filters['kategori']);
        }

        if ($filters['status_dosen'] !== '') {
            $collection = $collection->where('status_dosen', $filters['status_dosen']);
        }

        if ($filters['q'] !== '') {
            $q = mb_strtolower($filters['q']);
            $collection = $collection->filter(function (array $row) use ($q): bool {
                return str_contains(mb_strtolower($row['mahasiswa_nim']), $q)
                    || str_contains(mb_strtolower($row['mahasiswa_nama']), $q)
                    || str_contains(mb_strtolower($row['judul']), $q);
            });
        }

        return $collection->values();
    }
}
