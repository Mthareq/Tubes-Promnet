<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class MasterMahasiswaController extends Controller
{
    /**
     * Tampilkan daftar data master mahasiswa beserta ringkasan & filter.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'angkatan' => trim((string) $request->query('angkatan', '')),
            'status' => trim((string) $request->query('status', '')),
            'sort' => trim((string) $request->query('sort', 'nim_asc')),
        ];

        $data = [
            'mahasiswa' => collect(),
            'angkatanList' => collect(),
            'totalMahasiswa' => 0,
            'profilLengkapCount' => 0,
            'rataRataPoin' => 0.0,
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $allMahasiswa = Mahasiswa::query()
                ->with(['proyek.validasi', 'organisasi.validasi', 'lomba.validasi'])
                ->get();

            $data['totalMahasiswa'] = $allMahasiswa->count();
            $data['profilLengkapCount'] = $allMahasiswa->filter(function (Mahasiswa $mhs): bool {
                $skills = is_array($mhs->daftar_keahlian) ? $mhs->daftar_keahlian : [];

                return ! empty($mhs->bio_headline) && count($skills) > 0 && ! empty($mhs->kontak);
            })->count();

            $totalPoinSemua = $allMahasiswa->sum(fn (Mahasiswa $mhs) => $this->ringkasanValidasi($mhs)['poin']);
            $data['rataRataPoin'] = $data['totalMahasiswa'] > 0
                ? round($totalPoinSemua / $data['totalMahasiswa'], 1)
                : 0.0;

            $data['angkatanList'] = Mahasiswa::query()
                ->distinct()
                ->orderByDesc('angkatan')
                ->pluck('angkatan')
                ->values();

            $query = $this->filteredQuery($filters);
            $paginated = $query->paginate(10)->withQueryString();

            $paginated->getCollection()->transform(function (Mahasiswa $mhs): Mahasiswa {
                $ringkasan = $this->ringkasanValidasi($mhs);
                $mhs->setAttribute('total_poin', $ringkasan['poin']);
                $mhs->setAttribute('terverifikasi_count', $ringkasan['terverifikasi']);

                return $mhs;
            });

            $data['mahasiswa'] = $paginated;
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('admin.master-mahasiwa.index', $data);
    }

    /**
     * Tampilkan form tambah mahasiswa baru.
     */
    public function create(): View
    {
        return view('admin.master-mahasiwa.create');
    }

    /**
     * Simpan mahasiswa baru beserta akun pengguna terkait.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswa,nim'],
            'nama' => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:2100'],
            'username' => ['required', 'string', 'max:50', 'unique:pengguna,username'],
            'email_institusi' => ['required', 'email', 'max:100', 'unique:pengguna,email_institusi'],
            'password' => ['required', 'string', 'min:4', 'max:255'],
            'bio_headline' => ['nullable', 'string', 'max:255'],
            'keahlian' => ['nullable', 'string', 'max:500'],
            'kontak' => ['nullable', 'string', 'max:50'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email_institusi.required' => 'Email institusi wajib diisi.',
            'email_institusi.unique' => 'Email institusi sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $keahlian = $this->parseKeahlian($validated['keahlian'] ?? '');

        DB::transaction(function () use ($validated, $keahlian, $request): void {
            $pengguna = Pengguna::create([
                'username' => $validated['username'],
                'email_institusi' => $validated['email_institusi'],
                'password' => $validated['password'],
                'peran' => 'mahasiswa',
                'status_aktif' => $request->boolean('status_aktif', true),
            ]);

            Mahasiswa::create([
                'pengguna_id' => $pengguna->id,
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'angkatan' => $validated['angkatan'],
                'bio_headline' => $validated['bio_headline'] ?? null,
                'daftar_keahlian' => $keahlian,
                'kontak' => $validated['kontak'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.mahasiswa')
            ->with('status', 'Data mahasiswa '.$validated['nama'].' berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit data mahasiswa.
     */
    public function edit(Mahasiswa $mahasiswa): View
    {
        $mahasiswa->load('pengguna');

        return view('admin.master-mahasiwa.edit', compact('mahasiswa'));
    }

    /**
     * Perbarui data mahasiswa dan akun pengguna terkait.
     */
    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $mahasiswa->load('pengguna');
        $penggunaId = $mahasiswa->pengguna_id;

        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:20', Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa->id)],
            'nama' => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:2100'],
            'username' => ['required', 'string', 'max:50', Rule::unique('pengguna', 'username')->ignore($penggunaId)],
            'email_institusi' => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email_institusi')->ignore($penggunaId)],
            'password' => ['nullable', 'string', 'min:4', 'max:255'],
            'bio_headline' => ['nullable', 'string', 'max:255'],
            'keahlian' => ['nullable', 'string', 'max:500'],
            'kontak' => ['nullable', 'string', 'max:50'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email_institusi.required' => 'Email institusi wajib diisi.',
            'email_institusi.unique' => 'Email institusi sudah terdaftar.',
        ]);

        $keahlian = $this->parseKeahlian($validated['keahlian'] ?? '');

        DB::transaction(function () use ($validated, $keahlian, $mahasiswa, $request): void {
            $penggunaData = [
                'username' => $validated['username'],
                'email_institusi' => $validated['email_institusi'],
                'status_aktif' => $request->boolean('status_aktif'),
            ];

            if (! empty($validated['password'])) {
                $penggunaData['password'] = $validated['password'];
            }

            $mahasiswa->pengguna?->update($penggunaData);

            $mahasiswa->update([
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'angkatan' => $validated['angkatan'],
                'bio_headline' => $validated['bio_headline'] ?? null,
                'daftar_keahlian' => $keahlian,
                'kontak' => $validated['kontak'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.mahasiswa')
            ->with('status', 'Data mahasiswa '.$validated['nama'].' berhasil diperbarui.');
    }

    /**
     * Hapus data mahasiswa beserta akun pengguna terkait.
     */
    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $nama = $mahasiswa->nama;

        DB::transaction(function () use ($mahasiswa): void {
            if ($mahasiswa->pengguna) {
                $mahasiswa->pengguna->delete();
            } else {
                $mahasiswa->delete();
            }
        });

        return redirect()
            ->route('admin.mahasiswa')
            ->with('status', 'Data mahasiswa '.$nama.' berhasil dihapus.');
    }

    /**
     * Ekspor data master mahasiswa terfilter ke format CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'angkatan' => trim((string) $request->query('angkatan', '')),
            'status' => trim((string) $request->query('status', '')),
            'sort' => trim((string) $request->query('sort', 'nim_asc')),
        ];

        $rows = $this->filteredQuery($filters)->get();

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['NIM', 'Nama', 'Angkatan', 'Email Institusi', 'Kontak', 'Headline', 'Keahlian', 'Total Poin', 'Terverifikasi', 'Status Akun']);

            foreach ($rows as $mhs) {
                $ringkasan = $this->ringkasanValidasi($mhs);
                $skills = is_array($mhs->daftar_keahlian) ? implode(', ', $mhs->daftar_keahlian) : '';
                $status = $mhs->pengguna?->status_aktif ? 'Aktif' : 'Nonaktif';

                fputcsv($out, [
                    $mhs->nim,
                    $mhs->nama,
                    $mhs->angkatan,
                    $mhs->pengguna?->email_institusi ?? '-',
                    $mhs->kontak ?? '-',
                    $mhs->bio_headline ?? '-',
                    $skills,
                    $ringkasan['poin'],
                    $ringkasan['terverifikasi'],
                    $status,
                ]);
            }

            fclose($out);
        }, 'data-master-mahasiswa.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Impor data mahasiswa dari file CSV.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file_csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'file_csv.required' => 'Pilih file CSV terlebih dahulu.',
            'file_csv.mimes' => 'Format file harus berupa CSV.',
        ]);

        $path = $request->file('file_csv')->getRealPath();
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->with('status', 'Gagal membaca file CSV.');
        }

        $header = fgetcsv($handle);
        $imported = 0;

        DB::transaction(function () use ($handle, $header, &$imported): void {
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 4) {
                    continue;
                }

                // Dukungan urutan kolom: nim, nama, angkatan, email_institusi, [username], [password], [bio_headline], [keahlian], [kontak]
                $nim = trim((string) ($row[0] ?? ''));
                $nama = trim((string) ($row[1] ?? ''));
                $angkatan = (int) trim((string) ($row[2] ?? date('Y')));
                $email = trim((string) ($row[3] ?? ''));

                if ($nim === '' || $nama === '' || $email === '') {
                    continue;
                }

                // Lewati baris header jika header tidak terbaca sebelumnya
                if (strtolower($nim) === 'nim' && $header !== false) {
                    continue;
                }

                $username = trim((string) ($row[4] ?? '')) ?: $nim;
                $password = trim((string) ($row[5] ?? '')) ?: $nim;
                $headline = trim((string) ($row[6] ?? '')) ?: null;
                $keahlian = $this->parseKeahlian((string) ($row[7] ?? ''));
                $kontak = trim((string) ($row[8] ?? '')) ?: null;

                $existing = Mahasiswa::where('nim', $nim)->first();
                if ($existing) {
                    $existing->update([
                        'nama' => $nama,
                        'angkatan' => $angkatan,
                        'bio_headline' => $headline ?? $existing->bio_headline,
                        'daftar_keahlian' => count($keahlian) > 0 ? $keahlian : $existing->daftar_keahlian,
                        'kontak' => $kontak ?? $existing->kontak,
                    ]);
                    $imported++;
                    continue;
                }

                if (Pengguna::where('email_institusi', $email)->orWhere('username', $username)->exists()) {
                    continue;
                }

                $pengguna = Pengguna::create([
                    'username' => $username,
                    'email_institusi' => $email,
                    'password' => $password,
                    'peran' => 'mahasiswa',
                    'status_aktif' => true,
                ]);

                Mahasiswa::create([
                    'pengguna_id' => $pengguna->id,
                    'nim' => $nim,
                    'nama' => $nama,
                    'angkatan' => $angkatan,
                    'bio_headline' => $headline,
                    'daftar_keahlian' => $keahlian,
                    'kontak' => $kontak,
                ]);

                $imported++;
            }
        });

        fclose($handle);

        return redirect()
            ->route('admin.mahasiswa')
            ->with('status', "Berhasil mengimpor {$imported} data mahasiswa.");
    }

    /**
     * Bangun query mahasiswa terfilter untuk index dan export.
     */
    private function filteredQuery(array $filters)
    {
        $query = Mahasiswa::query()
            ->with(['pengguna', 'proyek.validasi', 'organisasi.validasi', 'lomba.validasi']);

        if ($filters['q'] !== '') {
            $q = $filters['q'];
            $query->where(function ($sub) use ($q): void {
                $sub->where('nim', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('bio_headline', 'like', "%{$q}%")
                    ->orWhere('daftar_keahlian', 'like', "%{$q}%")
                    ->orWhereHas('pengguna', function ($u) use ($q): void {
                        $u->where('email_institusi', 'like', "%{$q}%");
                    });
            });
        }

        if ($filters['angkatan'] !== '') {
            $query->where('angkatan', $filters['angkatan']);
        }

        if ($filters['status'] === 'aktif') {
            $query->whereHas('pengguna', fn ($u) => $u->where('status_aktif', true));
        } elseif ($filters['status'] === 'nonaktif') {
            $query->whereHas('pengguna', fn ($u) => $u->where('status_aktif', false));
        }

        return match ($filters['sort']) {
            'nim_desc' => $query->orderByDesc('nim'),
            'nama_asc' => $query->orderBy('nama'),
            'angkatan_desc' => $query->orderByDesc('angkatan')->orderBy('nim'),
            default => $query->orderBy('nim'),
        };
    }

    /**
     * Hitung total poin dan jumlah aktivitas terverifikasi milik mahasiswa.
     */
    private function ringkasanValidasi(Mahasiswa $mhs): array
    {
        $aktivitas = collect()
            ->merge($mhs->proyek)
            ->merge($mhs->organisasi)
            ->merge($mhs->lomba);

        $terverifikasi = $aktivitas->filter(fn ($row) => $row->validasi?->status_dosen === 'disetujui');

        return [
            'poin' => (int) $terverifikasi->sum(fn ($row) => (int) ($row->validasi?->poin ?? 0)),
            'terverifikasi' => $terverifikasi->count(),
        ];
    }

    /**
     * Ubah input keahlian dipisahkan koma menjadi array bersih.
     */
    private function parseKeahlian(string $raw): array
    {
        return collect(explode(',', $raw))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
