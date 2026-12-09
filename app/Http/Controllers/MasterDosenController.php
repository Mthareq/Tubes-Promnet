<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class MasterDosenController extends Controller
{
    /**
     * Tampilkan daftar data master dosen beserta ringkasan & filter.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jabatan' => trim((string) $request->query('jabatan', '')),
            'status' => trim((string) $request->query('status', '')),
            'sort' => trim((string) $request->query('sort', 'nama_asc')),
        ];

        $data = [
            'dosen' => collect(),
            'jabatanList' => collect(),
            'totalDosen' => 0,
            'totalDivalidasi' => 0,
            'totalMenunggu' => 0,
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $allDosen = Dosen::query()
                ->with(['proyek.validasi', 'lomba.validasi'])
                ->get();

            $data['totalDosen'] = $allDosen->count();
            $data['totalDivalidasi'] = $allDosen->sum(fn (Dosen $d) => $this->ringkasanValidasi($d)['tervalidasi']);
            $data['totalMenunggu'] = $allDosen->sum(fn (Dosen $d) => $this->ringkasanValidasi($d)['menunggu']);

            $data['jabatanList'] = Dosen::query()
                ->whereNotNull('jabatan')
                ->where('jabatan', '!=', '')
                ->distinct()
                ->orderBy('jabatan')
                ->pluck('jabatan')
                ->values();

            $paginated = $this->filteredQuery($filters)->paginate(10)->withQueryString();

            $paginated->getCollection()->transform(function (Dosen $d): Dosen {
                $ringkasan = $this->ringkasanValidasi($d);
                $d->setAttribute('tervalidasi_count', $ringkasan['tervalidasi']);
                $d->setAttribute('menunggu_count', $ringkasan['menunggu']);

                return $d;
            });

            $data['dosen'] = $paginated;
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('admin.master-dosen.index', $data);
    }

    /**
     * Tampilkan form tambah dosen baru.
     */
    public function create(): View
    {
        return view('admin.master-dosen.create');
    }

    /**
     * Simpan dosen baru beserta akun pengguna terkait.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:30', 'unique:dosen,nip'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'username' => ['required', 'string', 'max:50', 'unique:pengguna,username'],
            'email_institusi' => ['required', 'email', 'max:100', 'unique:pengguna,email_institusi'],
            'password' => ['required', 'string', 'min:4', 'max:255'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email_institusi.required' => 'Email institusi wajib diisi.',
            'email_institusi.unique' => 'Email institusi sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        DB::transaction(function () use ($validated, $request): void {
            $pengguna = Pengguna::create([
                'username' => $validated['username'],
                'email_institusi' => $validated['email_institusi'],
                'password' => $validated['password'],
                'peran' => 'dosen',
                'status_aktif' => $request->boolean('status_aktif', true),
            ]);

            Dosen::create([
                'pengguna_id' => $pengguna->id,
                'nip' => $validated['nip'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jabatan' => $validated['jabatan'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.dosen')
            ->with('status', 'Data dosen '.$validated['nama_lengkap'].' berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit data dosen.
     */
    public function edit(Dosen $dosen): View
    {
        $dosen->load('pengguna');

        return view('admin.master-dosen.edit', compact('dosen'));
    }

    /**
     * Perbarui data dosen dan akun pengguna terkait.
     */
    public function update(Request $request, Dosen $dosen): RedirectResponse
    {
        $dosen->load('pengguna');
        $penggunaId = $dosen->pengguna_id;

        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:30', Rule::unique('dosen', 'nip')->ignore($dosen->id)],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'username' => ['required', 'string', 'max:50', Rule::unique('pengguna', 'username')->ignore($penggunaId)],
            'email_institusi' => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email_institusi')->ignore($penggunaId)],
            'password' => ['nullable', 'string', 'min:4', 'max:255'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email_institusi.required' => 'Email institusi wajib diisi.',
            'email_institusi.unique' => 'Email institusi sudah terdaftar.',
        ]);

        DB::transaction(function () use ($validated, $dosen, $request): void {
            $penggunaData = [
                'username' => $validated['username'],
                'email_institusi' => $validated['email_institusi'],
                'status_aktif' => $request->boolean('status_aktif'),
            ];

            if (! empty($validated['password'])) {
                $penggunaData['password'] = $validated['password'];
            }

            $dosen->pengguna?->update($penggunaData);

            $dosen->update([
                'nip' => $validated['nip'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jabatan' => $validated['jabatan'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.dosen')
            ->with('status', 'Data dosen '.$validated['nama_lengkap'].' berhasil diperbarui.');
    }

    /**
     * Hapus data dosen beserta akun pengguna terkait.
     */
    public function destroy(Dosen $dosen): RedirectResponse
    {
        $nama = $dosen->nama_lengkap;

        DB::transaction(function () use ($dosen): void {
            if ($dosen->pengguna) {
                $dosen->pengguna->delete();
            } else {
                $dosen->delete();
            }
        });

        return redirect()
            ->route('admin.dosen')
            ->with('status', 'Data dosen '.$nama.' berhasil dihapus.');
    }

    /**
     * Ekspor data master dosen terfilter ke format CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jabatan' => trim((string) $request->query('jabatan', '')),
            'status' => trim((string) $request->query('status', '')),
            'sort' => trim((string) $request->query('sort', 'nama_asc')),
        ];

        $rows = $this->filteredQuery($filters)->get();

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['NIP', 'Nama Lengkap', 'Jabatan Akademik', 'No. Telepon', 'Email Institusi', 'Tervalidasi', 'Menunggu', 'Status Akun']);

            foreach ($rows as $d) {
                $ringkasan = $this->ringkasanValidasi($d);
                $status = $d->pengguna?->status_aktif ? 'Aktif' : 'Nonaktif';

                fputcsv($out, [
                    $d->nip,
                    $d->nama_lengkap,
                    $d->jabatan ?? '-',
                    $d->no_telepon ?? '-',
                    $d->pengguna?->email_institusi ?? '-',
                    $ringkasan['tervalidasi'],
                    $ringkasan['menunggu'],
                    $status,
                ]);
            }

            fclose($out);
        }, 'data-master-dosen.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Impor data dosen dari file CSV.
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
                if (count($row) < 3) {
                    continue;
                }

                // Dukungan urutan kolom: nip, nama_lengkap, email_institusi, [jabatan], [no_telepon], [username], [password]
                $nip = trim((string) ($row[0] ?? ''));
                $nama = trim((string) ($row[1] ?? ''));
                $email = trim((string) ($row[2] ?? ''));

                if ($nip === '' || $nama === '' || $email === '') {
                    continue;
                }

                if (strtolower($nip) === 'nip' && $header !== false) {
                    continue;
                }

                $jabatan = trim((string) ($row[3] ?? '')) ?: null;
                $telepon = trim((string) ($row[4] ?? '')) ?: null;
                $username = trim((string) ($row[5] ?? '')) ?: $nip;
                $password = trim((string) ($row[6] ?? '')) ?: $nip;

                $existing = Dosen::where('nip', $nip)->first();
                if ($existing) {
                    $existing->update([
                        'nama_lengkap' => $nama,
                        'jabatan' => $jabatan ?? $existing->jabatan,
                        'no_telepon' => $telepon ?? $existing->no_telepon,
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
                    'peran' => 'dosen',
                    'status_aktif' => true,
                ]);

                Dosen::create([
                    'pengguna_id' => $pengguna->id,
                    'nip' => $nip,
                    'nama_lengkap' => $nama,
                    'jabatan' => $jabatan,
                    'no_telepon' => $telepon,
                ]);

                $imported++;
            }
        });

        fclose($handle);

        return redirect()
            ->route('admin.dosen')
            ->with('status', "Berhasil mengimpor {$imported} data dosen.");
    }

    /**
     * Bangun query dosen terfilter untuk index dan export.
     */
    private function filteredQuery(array $filters)
    {
        $query = Dosen::query()
            ->with(['pengguna', 'proyek.validasi', 'lomba.validasi']);

        if ($filters['q'] !== '') {
            $q = $filters['q'];
            $query->where(function ($sub) use ($q): void {
                $sub->where('nip', 'like', "%{$q}%")
                    ->orWhere('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('jabatan', 'like', "%{$q}%")
                    ->orWhereHas('pengguna', function ($u) use ($q): void {
                        $u->where('email_institusi', 'like', "%{$q}%");
                    });
            });
        }

        if ($filters['jabatan'] !== '') {
            $query->where('jabatan', $filters['jabatan']);
        }

        if ($filters['status'] === 'aktif') {
            $query->whereHas('pengguna', fn ($u) => $u->where('status_aktif', true));
        } elseif ($filters['status'] === 'nonaktif') {
            $query->whereHas('pengguna', fn ($u) => $u->where('status_aktif', false));
        }

        return match ($filters['sort']) {
            'nama_desc' => $query->orderByDesc('nama_lengkap'),
            'nip_asc' => $query->orderBy('nip'),
            default => $query->orderBy('nama_lengkap'),
        };
    }

    /**
     * Hitung jumlah aktivitas tervalidasi dan menunggu milik dosen.
     */
    private function ringkasanValidasi(Dosen $dosen): array
    {
        $aktivitas = collect()
            ->merge($dosen->proyek)
            ->merge($dosen->lomba);

        $tervalidasi = $aktivitas->filter(fn ($row) => $row->validasi?->status_dosen === 'disetujui')->count();
        $menunggu = $aktivitas->filter(fn ($row) => ($row->validasi?->status_dosen ?? 'menunggu') === 'menunggu')->count();

        return [
            'tervalidasi' => $tervalidasi,
            'menunggu' => $menunggu,
        ];
    }
}
