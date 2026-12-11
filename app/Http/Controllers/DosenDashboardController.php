<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Proyek;
use App\Models\Validasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

/**
 * Dashboard Validasi Dosen SIPKPM.
 * Data diambil dari database; bila kosong / DB belum siap -> 0 & "Belum ada data".
 */
class DosenDashboardController extends Controller
{
    private function types(): array
    {
        return [
            'proyek' => ['model' => Proyek::class, 'judul' => 'judul_proyek'],
            'lomba' => ['model' => Lomba::class, 'judul' => 'nama_kompetisi'],
        ];
    }

    private function kategoriLabel(string $slug, $row): string
    {
        if ($slug === 'lomba') {
            return 'Lomba & Prestasi';
        }

        $jenis = strtolower((string) ($row->jenis ?? ''));

        return match ($jenis) {
            'pengabdian' => 'Pengabdian Masyarakat',
            'mandiri' => 'Proyek Mandiri',
            default => 'Proyek Penelitian',
        };
    }

    private function collectData(Request $request): array
    {
        $status = in_array($request->query('status'), ['menunggu', 'revisi', 'disetujui'], true)
            ? $request->query('status')
            : 'menunggu';

        $data = [
            'namaDosen' => Auth::user()->username ?? 'Dosen',
            'menunggu' => 0,
            'divalidasi' => 0,
            'revisi' => 0,
            'mahasiswaCount' => 0,
            'daftar' => collect(),
            'status' => $status,
            'q' => trim((string) $request->query('q', '')),
            'jenis' => trim((string) $request->query('jenis', '')),
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $user = Auth::user();
            $dosen = Dosen::query()->where('pengguna_id', Auth::id())->first();
            if (! $dosen && $user && $user->peran === 'dosen') {
                $dosen = Dosen::query()->firstOrCreate(
                    ['pengguna_id' => $user->id],
                    [
                        'nip' => $user->username ?: 'DSN-'.$user->id,
                        'nama_lengkap' => $user->username ?: 'Dosen Validator',
                    ]
                );
            }
            if (! $dosen) {
                return $data;
            }

            $data['namaDosen'] = $dosen->nama_lengkap ?: $data['namaDosen'];

            $mahasiswaIds = collect();
            $aktivitas = collect();

            foreach ($this->types() as $slug => $type) {
                $rows = $type['model']::query()
                    ->where(function ($q) use ($dosen): void {
                        $q->where('dosen_id', $dosen->id)
                            ->orWhereNull('dosen_id');
                    })
                    ->with(['mahasiswa', 'dosen'])
                    ->orderByDesc('id')
                    ->get();

                foreach ($rows as $row) {
                    $validasi = Validasi::query()
                        ->where('validatable_type', $type['model'])
                        ->where('validatable_id', $row->id)
                        ->orderByDesc('id')
                        ->first();

                    $statusValidasi = $validasi?->status_dosen ?? 'menunggu';
                    if ($statusValidasi === 'tidak_perlu') {
                        continue;
                    }

                    $mahasiswaIds->push($row->mahasiswa_id);
                    if ($statusValidasi === 'disetujui') {
                        $statusKey = 'disetujui';
                        $statusTeks = 'Sudah Divalidasi';
                    } elseif ($statusValidasi === 'revisi') {
                        $statusKey = 'revisi';
                        $statusTeks = 'Diminta Revisi';
                    } else {
                        $statusKey = 'menunggu';
                        $statusTeks = 'Baru masuk • '.optional($row->created_at)->diffForHumans().' lalu';
                    }

                    $aktivitas->push([
                        'slug' => $slug,
                        'aktivitas_id' => $row->id,
                        'validasi_id' => $validasi?->id,
                        'kategori' => $this->kategoriLabel($slug, $row),
                        'status' => $statusKey,
                        'status_teks' => $statusTeks,
                        'judul' => $row->{$type['judul']},
                        'nama' => optional($row->mahasiswa)->nama ?? '-',
                        'nim' => optional($row->mahasiswa)->nim ?? '-',
                        'angkatan' => optional($row->mahasiswa)->angkatan ?? '-',
                        'peran' => $slug === 'proyek'
                            ? ($row->peran ?? '-')
                            : (($row->peringkat_juara ?? $row->tingkat ?? '-')),
                        'periode' => $slug === 'proyek'
                            ? ($row->durasi ?? '-')
                            : (string) ($row->tahun ?? '-'),
                        'deskripsi' => $slug === 'proyek'
                            ? ($row->deskripsi ?? '-')
                            : ($row->penyelenggara ?? '-'),
                        'file_bukti' => $validasi?->file_bukti ?? '',
                        'catatan' => $validasi?->catatan_revisi,
                        'waktu' => optional($row->created_at)->diffForHumans() ?? '-',
                    ]);
                }
            }

            $data['mahasiswaCount'] = $mahasiswaIds->filter()->unique()->count();
            $data['menunggu'] = $aktivitas->where('status', 'menunggu')->count();
            $data['divalidasi'] = $aktivitas->where('status', 'disetujui')->count();
            $data['revisi'] = $aktivitas->where('status', 'revisi')->count();

            $filtered = $aktivitas->where('status', $status);

            if ($data['jenis'] !== '') {
                $filtered = $filtered->where('slug', $data['jenis']);
            }

            if ($data['q'] !== '') {
                $q = $data['q'];
                $filtered = $filtered->filter(function ($item) use ($q) {
                    return str_contains(strtolower($item['nama']), strtolower($q))
                        || str_contains(strtolower($item['nim']), strtolower($q));
                });
            }

            $data['daftar'] = $filtered->values();
        } catch (Throwable $e) {
            $data['dbError'] = true;
        }

        return $data;
    }

    public function index(Request $request): View
    {
        $data = $this->collectData($request);

        $data['tabCounts'] = [
            'menunggu' => $data['menunggu'],
            'revisi' => $data['revisi'],
            'disetujui' => $data['divalidasi'],
        ];

        $selectedId = $request->query('id');
        $data['selected'] = $data['daftar']->firstWhere('validasi_id', $selectedId)
            ?? $data['daftar']->firstWhere('aktivitas_id', $selectedId)
            ?? $data['daftar']->first();

        return view('dosen.dashboard', $data);
    }

    /**
     * Setujui (valid) pengajuan yang ditandai ke dosen ini.
     */
    public function setujui(Request $request, string $slug, int $aktivitasId)
    {
        $model = $this->types()[$slug]['model'] ?? null;
        $dosen = Dosen::query()->where('pengguna_id', Auth::id())->first();
        $aktivitas = $model
            ? $model::query()->where('id', $aktivitasId)->where(function ($q) use ($dosen): void {
                if ($dosen) {
                    $q->where('dosen_id', $dosen->id)->orWhereNull('dosen_id');
                }
            })->first()
            : null;

        if (! $model || ! $dosen || ! $aktivitas) {
            return back()->withErrors('Pengajuan tidak ditemukan.');
        }

        if ($aktivitas->dosen_id === null) {
            $aktivitas->update(['dosen_id' => $dosen->id]);
        }

        $validasi = Validasi::query()
            ->where('validatable_type', $model)
            ->where('validatable_id', $aktivitasId)
            ->firstOrNew();

        $validasi->fill([
            'validatable_type' => $model,
            'validatable_id' => $aktivitasId,
            'status_dosen' => 'disetujui',
            'catatan_revisi' => null,
        ]);
        if (! $validasi->file_bukti) {
            $validasi->file_bukti = '-';
        }
        $validasi->save();

        return back()->with('status', 'Pengajuan dinyatakan valid.');
    }

    /**
     * Minta revisi pengajuan dengan catatan wajib.
     */
    public function revisi(Request $request, string $slug, int $aktivitasId)
    {
        $valid = $request->validate([
            'catatan_revisi' => ['required', 'string', 'max:500'],
        ], [
            'catatan_revisi.required' => 'Catatan revisi wajib diisi.',
        ]);

        $model = $this->types()[$slug]['model'] ?? null;
        $dosen = Dosen::query()->where('pengguna_id', Auth::id())->first();
        $aktivitas = $model
            ? $model::query()->where('id', $aktivitasId)->where(function ($q) use ($dosen): void {
                if ($dosen) {
                    $q->where('dosen_id', $dosen->id)->orWhereNull('dosen_id');
                }
            })->first()
            : null;

        if (! $model || ! $dosen || ! $aktivitas) {
            return back()->withErrors('Pengajuan tidak ditemukan.');
        }

        if ($aktivitas->dosen_id === null) {
            $aktivitas->update(['dosen_id' => $dosen->id]);
        }

        $validasi = Validasi::query()
            ->where('validatable_type', $model)
            ->where('validatable_id', $aktivitasId)
            ->firstOrNew();

        $validasi->fill([
            'validatable_type' => $model,
            'validatable_id' => $aktivitasId,
            'status_dosen' => 'revisi',
            'catatan_revisi' => $valid['catatan_revisi'],
        ]);
        if (! $validasi->file_bukti) {
            $validasi->file_bukti = '-';
        }
        $validasi->save();

        return back()->with('status', 'Catatan revisi telah dikirim.');
    }
}
