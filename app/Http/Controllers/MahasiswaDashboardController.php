<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Organisasi;
use App\Models\Proyek;
use App\Models\Validasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

/**
 * Dashboard Portofolio Mahasiswa SIPKPM.
 *
 * Semua angka diambil dari database milik mahasiswa yang sedang login.
 * Bila belum ada data (atau database belum dapat diakses), angka = 0 dan
 * daftar = kosong agar halaman tetap tampil dengan "Belum ada data".
 */
class MahasiswaDashboardController extends Controller
{
    private function activityTypes(): array
    {
        return [
            'proyek' => ['model' => Proyek::class, 'label' => 'Pengalaman Proyek', 'judul' => 'judul_proyek'],
            'organisasi' => ['model' => Organisasi::class, 'label' => 'Organisasi & Kepanitiaan', 'judul' => 'nama_organisasi'],
            'lomba' => ['model' => Lomba::class, 'label' => 'Lomba & Prestasi', 'judul' => 'nama_kompetisi'],
        ];
    }

    private function collectData(Request $request): array
    {
        $statusFilter = in_array($request->query('status'), ['terverifikasi', 'menunggu', 'revisi'], true)
            ? $request->query('status')
            : 'semua';

        $data = [
            'nama' => Auth::user()->username ?? 'Mahasiswa',
            'nim' => '-',
            'angkatan' => '-',
            'headline' => '-',
            'keahlian' => [],
            'totalPoin' => 0,
            'profilLengkap' => 0,
            'terverifikasi' => 0,
            'menunggu' => 0,
            'revisi' => 0,
            'proyekCount' => 0,
            'organisasiCount' => 0,
            'lombaCount' => 0,
            'timeline' => collect(),
            'notifikasi' => collect(),
            'statusFilter' => $statusFilter,
            'dosenList' => collect(),
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $data['dosenList'] = Dosen::query()
                ->orderBy('nama_lengkap')
                ->pluck('nama_lengkap', 'id');

            $mhs = Mahasiswa::query()
                ->where('pengguna_id', Auth::id())
                ->first();

            if ($mhs) {
                $data['nama'] = $mhs->nama ?: $data['nama'];
                $data['nim'] = $mhs->nim ?: '-';
                $data['angkatan'] = $mhs->angkatan ?: '-';
                $data['headline'] = $mhs->bio_headline ?: '-';

                $keahlian = $mhs->daftar_keahlian;
                $data['keahlian'] = is_array($keahlian) ? $keahlian : (is_string($keahlian) ? json_decode($keahlian, true) ?: [] : []);

                $lengkap = 0;
                $lengkap += filled($mhs->bio_headline) ? 1 : 0;
                $lengkap += filled($mhs->kontak) ? 1 : 0;
                $lengkap += count($data['keahlian']) > 0 ? 1 : 0;
            }

            $aktivitas = collect();

            foreach ($this->activityTypes() as $slug => $type) {
                $query = $type['model']::query()->where('mahasiswa_id', optional($mhs)->id ?? -1);

                if ($slug === 'proyek') {
                    $data['proyekCount'] = (clone $query)->count();
                    $query->with('dosen');
                } elseif ($slug === 'organisasi') {
                    $data['organisasiCount'] = (clone $query)->count();
                } else {
                    $data['lombaCount'] = (clone $query)->count();
                    $query->with('dosen');
                }

                foreach ($query->get() as $row) {
                    $aktivitas->put($type['model'].':'.$row->id, [
                        'kategori' => $type['label'],
                        'slug' => $slug,
                        'judul' => $row->{$type['judul']},
                        'row' => $row,
                    ]);
                }
            }

            $lengkap += ($data['proyekCount'] > 0 ? 1 : 0)
                + ($data['organisasiCount'] > 0 ? 1 : 0)
                + ($data['lombaCount'] > 0 ? 1 : 0);
            $data['profilLengkap'] = (int) round(($lengkap / 6) * 100);

            $validasis = Validasi::query()->orderByDesc('id')->get();
            $timeline = collect();

            // Validasi yang dimiliki mahasiswa ini dipetakan ke aktivitasnya.
            foreach ($validasis as $v) {
                $item = null;
                foreach ($this->activityTypes() as $slug => $type) {
                    if (class_basename($v->validatable_type) === class_basename($type['model'])) {
                        if (($found = $aktivitas->get($type['model'].':'.$v->validatable_id)) !== null) {
                            $item = $found;
                        }
                        break;
                    }
                }

                if ($item === null) {
                    continue;
                }

                $row = $item['row'];
                $poin = (int) $v->poin;

                if ($v->status_dosen === 'disetujui' && $poin > 0) {
                    $status = 'terverifikasi';
                    $statusLabel = 'Terverifikasi • +'.$poin.' Poin';
                    $data['terverifikasi']++;
                    $data['totalPoin'] += $poin;
                } elseif ($v->status_dosen === 'revisi') {
                    $status = 'revisi';
                    $statusLabel = 'Perlu Revisi';
                    $data['revisi']++;
                } else {
                    $status = 'menunggu';
                    $statusLabel = $v->status_dosen === 'disetujui'
                        ? 'Menunggu Pengesahan Admin'
                        : 'Menunggu Validasi';
                    $data['menunggu']++;
                }

                $meta = $this->metaFor($item['slug'], $row);
                $validator = $this->validatorFor($item['slug'], $row);

                $timeline->push([
                    'id' => $v->id,
                    'slug' => $item['slug'],
                    'aktivitas_id' => $row->id,
                    'kategori' => $item['kategori'],
                    'status' => $status,
                    'status_label' => $statusLabel,
                    'judul' => $item['judul'],
                    'meta' => $meta,
                    'validator' => $validator,
                    'file_bukti' => $v->file_bukti,
                    'catatan' => $v->catatan_revisi,
                    'waktu' => optional($v->updated_at)->diffForHumans() ?? '-',
                ]);
            }

            $data['timeline'] = $timeline->values();

            // Aktivitas yang belum punya record validasi ikut tampil sebagai menunggu.
            foreach ($aktivitas as $key => $item) {
                $sudahAda = $timeline->contains(function ($t) use ($item) {
                    return $t['judul'] === $item['judul'] && $t['kategori'] === $item['kategori'];
                });
                if ($sudahAda) {
                    continue;
                }

                $data['menunggu']++;
                $data['timeline']->push([
                    'id' => null,
                    'slug' => $item['slug'],
                    'aktivitas_id' => $item['row']->id,
                    'kategori' => $item['kategori'],
                    'status' => 'menunggu',
                    'status_label' => 'Menunggu Validasi',
                    'judul' => $item['judul'],
                    'meta' => $this->metaFor($item['slug'], $item['row']),
                    'validator' => $this->validatorFor($item['slug'], $item['row']),
                    'file_bukti' => '',
                    'catatan' => null,
                    'waktu' => optional($item['row']->created_at)->diffForHumans() ?? '-',
                ]);
            }

            $data['timeline'] = $data['timeline']->values();

            $data['notifikasi'] = $data['timeline']
                ->filter(fn ($t) => $t['status'] !== 'menunggu')
                ->take(3)
                ->map(function ($t) {
                    return [
                        'teks' => $t['status'] === 'terverifikasi'
                            ? 'Aktivitas "'.$t['judul'].'" telah terverifikasi.'
                            : 'Aktivitas "'.$t['judul']."' perlu revisi.",
                        'waktu' => $t['waktu'],
                        'status' => $t['status'],
                    ];
                })
                ->values();
        } catch (Throwable $e) {
            $data['dbError'] = true;
        }

        return $data;
    }

    /**
     * Baris meta ringkas untuk kartu linimasa.
     */
    private function metaFor(string $slug, $row): string
    {
        return match ($slug) {
            'proyek' => trim(($row->peran ?? '-').' • '.($row->durasi ?? '-')),
            'organisasi' => trim(($row->jabatan ?? '-').' • '.($row->periode ?? '-')),
            'lomba' => trim(($row->tingkat ?? '-').' • '.($row->tahun ?? '-')),
            default => '-',
        };
    }

    /**
     * Nama validator: dosen terkait, atau admin prodi untuk organisasi.
     */
    private function validatorFor(string $slug, $row): string
    {
        if ($slug === 'organisasi') {
            return 'Validator: Admin Prodi Ilkom';
        }

        $dosenId = $row->dosen_id ?? null;
        if ($dosenId) {
            $nama = Dosen::query()->where('id', $dosenId)->value('nama_lengkap');
            if ($nama) {
                return 'Validator: '.$nama;
            }
        }

        return 'Validator: Belum ditentukan';
    }

    public function index(Request $request): View
    {
        $data = $this->collectData($request);

        if ($data['statusFilter'] !== 'semua') {
            $data['timeline'] = $data['timeline']
                ->where('status', $data['statusFilter'])
                ->values();
        }

        $data['tabCounts'] = [
            'semua' => $data['timeline']->count(),
            'terverifikasi' => $data['terverifikasi'],
            'menunggu' => $data['menunggu'],
            'revisi' => $data['revisi'],
        ];

        // "Semua" harus menghitung seluruh timeline, bukan hasil filter.
        $data['tabCounts']['semua'] = $data['terverifikasi'] + $data['menunggu'] + $data['revisi'];

        return view('mahasiswa.dashboard', $data);
    }
}
