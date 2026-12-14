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
use Illuminate\Support\Facades\Http;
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
            'fotoProfilUrl' => null,
            'bannerProfilUrl' => null,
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
                $data['fotoProfilUrl'] = $mhs->fotoProfilUrl();
                $data['bannerProfilUrl'] = $mhs->bannerProfilUrl();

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

    /**
     * Halaman Ekspor CV / Portofolio (PDF) dengan ringkasan otomatis Gemini AI.
     */
    public function eksporCv(Request $request): View
    {
        $user = Auth::user();
        $mhs = Mahasiswa::query()
            ->with(['pengguna', 'proyek.validasi', 'proyek.dosen', 'organisasi.validasi', 'lomba.validasi', 'lomba.dosen'])
            ->where('pengguna_id', $user?->id)
            ->first();

        $nama = $mhs?->nama ?: ($user?->username ?? 'Mahasiswa');
        $nim = $mhs?->nim ?: '-';
        $angkatan = $mhs?->angkatan ?: '-';
        $email = $mhs?->pengguna?->email_institusi ?? ($user?->email_institusi ?? '-');
        $kontak = $mhs?->kontak ?: '-';
        $headline = $mhs?->bio_headline ?: 'Mahasiswa Program Studi Pendidikan Ilmu Komputer';
        $keahlian = is_array($mhs?->daftar_keahlian) ? $mhs->daftar_keahlian : [];
        $fotoProfilUrl = $mhs?->fotoProfilUrl();

        $proyekAll = $mhs ? $mhs->proyek : collect();
        $organisasiAll = $mhs ? $mhs->organisasi : collect();
        $lombaAll = $mhs ? $mhs->lomba : collect();

        $proyekValid = $proyekAll->filter(fn (Proyek $p) => $p->validasi?->status_dosen === 'disetujui')->values();
        $organisasiValid = $organisasiAll->filter(fn (Organisasi $o) => $o->validasi?->status_dosen === 'disetujui')->values();
        $lombaValid = $lombaAll->filter(fn (Lomba $l) => $l->validasi?->status_dosen === 'disetujui')->values();

        // Jika belum ada yang terverifikasi, tampilkan seluruh aktivitas agar CV tetap informatif
        $proyek = $proyekValid->isNotEmpty() ? $proyekValid : $proyekAll;
        $organisasi = $organisasiValid->isNotEmpty() ? $organisasiValid : $organisasiAll;
        $lomba = $lombaValid->isNotEmpty() ? $lombaValid : $lombaAll;

        $totalPoin = (int) $proyekValid->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0))
            + (int) $organisasiValid->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0))
            + (int) $lombaValid->sum(fn ($r) => (int) ($r->validasi?->poin ?? 0));

        $cacheKey = 'cv_gemini_' . ($mhs?->id ?? $user?->id ?? 'guest');
        $aiResult = $request->boolean('refresh') ? null : session($cacheKey);

        if (! is_array($aiResult)) {
            $aiResult = $this->generateCvWithGemini([
                'nama' => $nama,
                'nim' => $nim,
                'angkatan' => $angkatan,
                'headline' => $headline,
                'keahlian' => $keahlian,
                'proyek' => $proyek->map(fn ($p) => $p->judul_proyek . ' (' . $p->peran . ', ' . $p->durasi . ')')->all(),
                'organisasi' => $organisasi->map(fn ($o) => $o->jabatan . ' di ' . $o->nama_organisasi . ' (' . $o->periode . ')')->all(),
                'lomba' => $lomba->map(fn ($l) => trim(($l->peringkat_juara ? $l->peringkat_juara . ' - ' : '') . $l->nama_kompetisi . ' (' . $l->tahun . ')'))->all(),
            ]);

            if ($aiResult['aiUsed']) {
                session([$cacheKey => $aiResult]);
            }
        }

        return view('mahasiswa.cv-export', [
            'nama' => $nama,
            'nim' => $nim,
            'angkatan' => $angkatan,
            'email' => $email,
            'kontak' => $kontak,
            'headline' => $headline,
            'keahlian' => $keahlian,
            'fotoProfilUrl' => $fotoProfilUrl,
            'proyek' => $proyek,
            'organisasi' => $organisasi,
            'lomba' => $lomba,
            'totalPoin' => $totalPoin,
            'terverifikasiCount' => $proyekValid->count() + $organisasiValid->count() + $lombaValid->count(),
            'summary' => $aiResult['summary'],
            'highlights' => $aiResult['highlights'],
            'aiUsed' => $aiResult['aiUsed'],
            'aiNote' => $aiResult['aiNote'],
        ]);
    }

    /**
     * Panggil Gemini API untuk menyusun ringkasan profesional dan sorotan CV.
     */
    private function generateCvWithGemini(array $profil): array
    {
        $fallbackSummary = $profil['headline']
            . ' Mahasiswa Program Studi Pendidikan Ilmu Komputer angkatan ' . $profil['angkatan']
            . ' dengan pengalaman dalam ' . (count($profil['proyek']) ?: 0) . ' proyek, '
            . (count($profil['organisasi']) ?: 0) . ' organisasi, dan '
            . (count($profil['lomba']) ?: 0) . ' kompetisi.';

        $fallbackHighlights = array_slice(array_merge($profil['lomba'], $profil['proyek'], $profil['organisasi']), 0, 3);

        $apiKey = (string) config('services.gemini.key');
        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');

        if ($apiKey === '') {
            return [
                'summary' => $fallbackSummary,
                'highlights' => $fallbackHighlights,
                'aiUsed' => false,
                'aiNote' => 'GEMINI_API_KEY belum dikonfigurasi.',
            ];
        }

        $prompt = "Buat ringkasan CV profesional dalam Bahasa Indonesia yang ringkas, elegan, dan ATS-friendly untuk mahasiswa berikut.\n"
            . "Data Mahasiswa:\n"
            . json_encode($profil, JSON_UNESCAPED_UNICODE) . "\n\n"
            . 'Kembalikan HANYA JSON valid dengan format: {"summary":"2-3 kalimat ringkasan profesional tentang mahasiswa ini","highlights":["poin pencapaian 1","poin pencapaian 2","poin pencapaian 3"]}';

        try {
            $response = Http::timeout(25)->post(
                'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . $apiKey,
                [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                        'temperature' => 0.5,
                    ],
                ]
            );

            if ($response->successful()) {
                $rawText = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
                $decoded = json_decode(trim($rawText), true);

                if (is_array($decoded) && ! empty($decoded['summary'])) {
                    return [
                        'summary' => (string) $decoded['summary'],
                        'highlights' => is_array($decoded['highlights'] ?? null)
                            ? array_values(array_filter(array_map('strval', $decoded['highlights'])))
                            : $fallbackHighlights,
                        'aiUsed' => true,
                        'aiNote' => 'Ringkasan CV disusun otomatis oleh Gemini AI (' . $model . ').',
                    ];
                }
            }

            return [
                'summary' => $fallbackSummary,
                'highlights' => $fallbackHighlights,
                'aiUsed' => false,
                'aiNote' => 'Gemini API merespons status ' . $response->status() . ', menggunakan template bawaan.',
            ];
        } catch (Throwable $e) {
            return [
                'summary' => $fallbackSummary,
                'highlights' => $fallbackHighlights,
                'aiUsed' => false,
                'aiNote' => 'Tidak dapat menghubungi Gemini API, menggunakan template bawaan.',
            ];
        }
    }
}
