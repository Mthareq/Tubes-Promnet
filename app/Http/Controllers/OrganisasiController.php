<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Organisasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class OrganisasiController extends Controller
{
    /**
     * Tampilkan daftar pengalaman organisasi & kepanitiaan mahasiswa.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'lingkup' => trim((string) $request->query('lingkup', '')),
            'status' => trim((string) $request->query('status', '')),
        ];

        $data = [
            'organisasi' => collect(),
            'stats' => [
                'total' => 0,
                'kemakom' => 0,
                'kampus' => 0,
                'eksternal' => 0,
                'terverifikasi' => 0,
            ],
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $mhs = Mahasiswa::query()->where('pengguna_id', Auth::id())->first();

            if ($mhs) {
                $all = Organisasi::query()
                    ->with('validasi')
                    ->where('mahasiswa_id', $mhs->id)
                    ->latest('updated_at')
                    ->get();

                $data['stats'] = [
                    'total' => $all->count(),
                    'kemakom' => $all->filter(fn (Organisasi $o) => str_contains(mb_strtolower($o->lingkupLabel()), 'kemakom'))->count(),
                    'kampus' => $all->filter(fn (Organisasi $o) => str_contains(mb_strtolower($o->lingkupLabel()), 'kampus') || str_contains(mb_strtolower($o->lingkupLabel()), 'ukm'))->count(),
                    'eksternal' => $all->filter(fn (Organisasi $o) => str_contains(mb_strtolower($o->lingkupLabel()), 'eksternal'))->count(),
                    'terverifikasi' => $all->filter(fn (Organisasi $o) => $o->validasi?->status_dosen === 'disetujui')->count(),
                ];

                $filtered = $all->filter(function (Organisasi $o) use ($filters): bool {
                    if ($filters['lingkup'] !== '') {
                        $lingkup = mb_strtolower($o->lingkupLabel());
                        if (! str_contains($lingkup, mb_strtolower($filters['lingkup']))) {
                            return false;
                        }
                    }

                    if ($filters['status'] !== '') {
                        $status = $o->validasi?->status_dosen ?? 'tidak_perlu';
                        $norm = match ($status) {
                            'disetujui' => 'disetujui',
                            'revisi' => 'revisi',
                            default => 'menunggu',
                        };
                        if ($norm !== $filters['status']) {
                            return false;
                        }
                    }

                    if ($filters['q'] !== '') {
                        $q = mb_strtolower($filters['q']);
                        $match = str_contains(mb_strtolower((string) $o->nama_organisasi), $q)
                            || str_contains(mb_strtolower((string) $o->jabatan), $q)
                            || str_contains(mb_strtolower((string) ($o->rincian_kontribusi ?? '')), $q);
                        if (! $match) {
                            return false;
                        }
                    }

                    return true;
                })->values();

                $data['organisasi'] = $filtered;
            }
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('mahasiswa.organisasi.index', $data);
    }

    /**
     * Simpan pengalaman organisasi/kepanitiaan baru dari popup modal.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_organisasi' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'periode' => ['required', 'string', 'max:50'],
            'lingkup' => ['nullable', 'string', 'max:100'],
            'rincian_kontribusi' => ['nullable', 'string', 'max:2000'],
            'file_bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'nama_organisasi.required' => 'Nama organisasi atau kepanitiaan wajib diisi.',
            'jabatan.required' => 'Jabatan atau posisi wajib diisi.',
            'periode.required' => 'Periode keaktifan wajib diisi.',
            'file_bukti.mimes' => 'Dokumen bukti harus berformat PDF, JPG, JPEG, PNG, atau WEBP.',
            'file_bukti.max' => 'Ukuran dokumen bukti maksimal 10 MB.',
        ]);

        $user = Auth::user();
        $mhs = Mahasiswa::query()->firstOrCreate(
            ['pengguna_id' => $user->id],
            [
                'nim' => $user->username ?: 'MHS-'.$user->id,
                'nama' => $user->username ?: 'Mahasiswa',
                'angkatan' => (int) date('Y'),
            ]
        );

        $path = '';
        if ($request->hasFile('file_bukti')) {
            Storage::disk('public')->makeDirectory('bukti-organisasi');
            $path = (string) $request->file('file_bukti')->store('bukti-organisasi', 'public');
        }

        $lingkup = trim((string) ($validated['lingkup'] ?? ''));
        $kontribusi = trim((string) ($validated['rincian_kontribusi'] ?? ''));
        $rincian = $lingkup !== ''
            ? ($kontribusi !== '' ? "Kategori: {$lingkup}\n{$kontribusi}" : "Kategori: {$lingkup}")
            : $kontribusi;

        DB::transaction(function () use ($validated, $mhs, $rincian, $path): void {
            $organisasi = Organisasi::create([
                'mahasiswa_id' => $mhs->id,
                'nama_organisasi' => $validated['nama_organisasi'],
                'jabatan' => $validated['jabatan'],
                'periode' => $validated['periode'],
                'rincian_kontribusi' => $rincian ?: null,
            ]);

            $organisasi->validasi()->create([
                'file_bukti' => $path,
                'status_dosen' => 'tidak_perlu',
                'catatan_revisi' => 'Menunggu pengesahan Admin Prodi.',
                'poin' => 0,
            ]);
        });

        return redirect()
            ->route('mahasiswa.organisasi')
            ->with('status', 'Pengalaman organisasi "'.$validated['nama_organisasi'].'" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit pengalaman organisasi.
     */
    public function edit(Organisasi $organisasi): View
    {
        $this->authorizeOwner($organisasi);
        $organisasi->load('validasi');

        return view('mahasiswa.organisasi.edit', compact('organisasi'));
    }

    /**
     * Perbarui data pengalaman organisasi.
     */
    public function update(Request $request, Organisasi $organisasi): RedirectResponse
    {
        $this->authorizeOwner($organisasi);

        $validated = $request->validate([
            'nama_organisasi' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'periode' => ['required', 'string', 'max:50'],
            'lingkup' => ['nullable', 'string', 'max:100'],
            'rincian_kontribusi' => ['nullable', 'string', 'max:2000'],
            'file_bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $lingkup = trim((string) ($validated['lingkup'] ?? ''));
        $kontribusi = trim((string) ($validated['rincian_kontribusi'] ?? ''));
        $rincian = $lingkup !== ''
            ? ($kontribusi !== '' ? "Kategori: {$lingkup}\n{$kontribusi}" : "Kategori: {$lingkup}")
            : $kontribusi;

        DB::transaction(function () use ($validated, $organisasi, $rincian, $request): void {
            $organisasi->update([
                'nama_organisasi' => $validated['nama_organisasi'],
                'jabatan' => $validated['jabatan'],
                'periode' => $validated['periode'],
                'rincian_kontribusi' => $rincian ?: null,
            ]);

            $validasiData = [];
            if ($request->hasFile('file_bukti')) {
                Storage::disk('public')->makeDirectory('bukti-organisasi');
                $validasiData['file_bukti'] = (string) $request->file('file_bukti')->store('bukti-organisasi', 'public');
            }

            if ($organisasi->validasi) {
                if ($organisasi->validasi->status_dosen === 'revisi') {
                    $validasiData['status_dosen'] = 'tidak_perlu';
                }
                if (! empty($validasiData)) {
                    $organisasi->validasi->update($validasiData);
                }
            } else {
                $organisasi->validasi()->create([
                    'file_bukti' => $validasiData['file_bukti'] ?? '',
                    'status_dosen' => 'tidak_perlu',
                    'poin' => 0,
                ]);
            }
        });

        return redirect()
            ->route('mahasiswa.organisasi')
            ->with('status', 'Pengalaman organisasi "'.$validated['nama_organisasi'].'" berhasil diperbarui.');
    }

    /**
     * Hapus pengalaman organisasi milik mahasiswa.
     */
    public function destroy(Organisasi $organisasi): RedirectResponse
    {
        $this->authorizeOwner($organisasi);
        $nama = $organisasi->nama_organisasi;

        DB::transaction(function () use ($organisasi): void {
            $organisasi->validasi()?->delete();
            $organisasi->delete();
        });

        return redirect()
            ->route('mahasiswa.organisasi')
            ->with('status', 'Pengalaman organisasi "'.$nama.'" berhasil dihapus.');
    }

    /**
     * Pastikan organisasi milik mahasiswa yang sedang login.
     */
    private function authorizeOwner(Organisasi $organisasi): void
    {
        $organisasi->loadMissing('mahasiswa');
        if ($organisasi->mahasiswa?->pengguna_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke data organisasi ini.');
        }
    }
}
