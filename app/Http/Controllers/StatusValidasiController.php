<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Organisasi;
use App\Models\Validasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class StatusValidasiController extends Controller
{
    /**
     * Tampilkan halaman Pemantauan Status Validasi & Revisi milik mahasiswa.
     */
    public function index(Request $request): View
    {
        $filters = [
            'tab' => in_array($request->query('tab'), ['semua', 'revisi', 'proses', 'terverifikasi'], true)
                ? (string) $request->query('tab')
                : 'semua',
            'q' => trim((string) $request->query('q', '')),
            'kategori' => trim((string) $request->query('kategori', '')),
        ];

        $data = [
            'items' => collect(),
            'counts' => [
                'semua' => 0,
                'revisi' => 0,
                'menunggu_dosen' => 0,
                'menunggu_admin' => 0,
                'proses' => 0,
                'terverifikasi' => 0,
            ],
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $mhs = Mahasiswa::query()->where('pengguna_id', Auth::id())->first();
            $dosenMap = Dosen::query()->pluck('nama_lengkap', 'id');

            if ($mhs) {
                $all = Validasi::query()
                    ->with('validatable')
                    ->latest('updated_at')
                    ->get()
                    ->map(function (Validasi $v) use ($mhs, $dosenMap): ?array {
                        $target = $v->validatable;
                        if (! $target || (int) ($target->mahasiswa_id ?? 0) !== (int) $mhs->id) {
                            return null;
                        }

                        $slug = $v->kategoriSlug();
                        $dosenNama = isset($target->dosen_id) && $target->dosen_id
                            ? $dosenMap->get($target->dosen_id)
                            : null;

                        $editUrl = match ($slug) {
                            'proyek' => route('mahasiswa.proyek.edit', $target->id),
                            'organisasi' => route('mahasiswa.organisasi.edit', $target->id),
                            'lomba' => route('mahasiswa.lomba.edit', $target->id),
                            default => '#',
                        };

                        return [
                            'id' => $v->id,
                            'slug' => $slug,
                            'kategori_label' => match ($slug) {
                                'proyek' => 'Pengalaman Proyek',
                                'organisasi' => 'Organisasi & Kepanitiaan',
                                'lomba' => 'Lomba & Prestasi',
                                default => 'Aktivitas',
                            },
                            'judul' => $v->judulAktivitas(),
                            'pipeline' => $v->statusPipeline(),
                            'status_dosen' => $v->status_dosen,
                            'dosen_nama' => $dosenNama,
                            'catatan_revisi' => $v->catatan_revisi,
                            'file_bukti' => $v->file_bukti,
                            'poin' => (int) $v->poin,
                            'created_at' => $v->created_at,
                            'updated_at' => $v->updated_at,
                            'edit_url' => $editUrl,
                        ];
                    })
                    ->filter()
                    ->values();

                $data['counts'] = [
                    'semua' => $all->count(),
                    'revisi' => $all->where('pipeline', 'revisi')->count(),
                    'menunggu_dosen' => $all->where('pipeline', 'menunggu_dosen')->count(),
                    'menunggu_admin' => $all->where('pipeline', 'menunggu_admin')->count(),
                    'proses' => $all->whereIn('pipeline', ['menunggu_dosen', 'menunggu_admin'])->count(),
                    'terverifikasi' => $all->where('pipeline', 'terverifikasi')->count(),
                ];

                $filtered = $all->filter(function (array $row) use ($filters): bool {
                    if ($filters['tab'] === 'revisi' && $row['pipeline'] !== 'revisi') {
                        return false;
                    } elseif ($filters['tab'] === 'proses' && ! in_array($row['pipeline'], ['menunggu_dosen', 'menunggu_admin'], true)) {
                        return false;
                    } elseif ($filters['tab'] === 'terverifikasi' && $row['pipeline'] !== 'terverifikasi') {
                        return false;
                    }

                    if ($filters['kategori'] !== '' && $row['slug'] !== $filters['kategori']) {
                        return false;
                    }

                    if ($filters['q'] !== '') {
                        $q = mb_strtolower($filters['q']);
                        $match = str_contains(mb_strtolower($row['judul']), $q)
                            || str_contains(mb_strtolower((string) ($row['dosen_nama'] ?? '')), $q)
                            || str_contains(mb_strtolower((string) ($row['catatan_revisi'] ?? '')), $q);
                        if (! $match) {
                            return false;
                        }
                    }

                    return true;
                })->values();

                $data['items'] = $filtered;
            }
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('mahasiswa.revisi.index', $data);
    }

    /**
     * Unggah ulang dokumen bukti perbaikan dan ajukan validasi kembali.
     */
    public function resubmit(Request $request, Validasi $validasi): RedirectResponse
    {
        $validasi->load('validatable.mahasiswa');
        $target = $validasi->validatable;

        if (! $target || $target->mahasiswa?->pengguna_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        $validated = $request->validate([
            'file_bukti' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'catatan_mahasiswa' => ['nullable', 'string', 'max:500'],
        ], [
            'file_bukti.required' => 'Pilih berkas bukti perbaikan terlebih dahulu.',
            'file_bukti.mimes' => 'Berkas harus berformat PDF, JPG, JPEG, PNG, atau WEBP.',
            'file_bukti.max' => 'Ukuran berkas maksimal 10 MB.',
        ]);

        Storage::disk('public')->makeDirectory('bukti-revisi');
        $path = (string) $request->file('file_bukti')->store('bukti-revisi', 'public');

        $isMandiri = $validasi->validatable_type === Organisasi::class || empty($target->dosen_id);

        $validasi->update([
            'file_bukti' => $path,
            'status_dosen' => $isMandiri ? 'tidak_perlu' : 'menunggu',
            'catatan_revisi' => ! empty($validated['catatan_mahasiswa'])
                ? 'Perbaikan mahasiswa: '.$validated['catatan_mahasiswa']
                : null,
        ]);

        return redirect()
            ->route('mahasiswa.validasi')
            ->with('status', 'Berkas perbaikan berhasil diunggah dan diajukan ulang untuk validasi.');
    }
}
