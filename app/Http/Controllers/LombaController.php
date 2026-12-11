<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class LombaController extends Controller
{
    /**
     * Tampilkan Etalase Lomba & Prestasi mahasiswa.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'tingkat' => trim((string) $request->query('tingkat', '')),
            'tahun' => trim((string) $request->query('tahun', '')),
            'status' => trim((string) $request->query('status', '')),
        ];

        $data = [
            'lomba' => collect(),
            'tahunList' => collect(),
            'dosenList' => collect(),
            'stats' => [
                'total' => 0,
                'nasional_internasional' => 0,
                'wilayah_lokal' => 0,
                'total_poin' => 0,
            ],
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $data['dosenList'] = Dosen::query()
                ->orderBy('nama_lengkap')
                ->get(['id', 'nama_lengkap', 'nip']);

            $mhs = Mahasiswa::query()->where('pengguna_id', Auth::id())->first();

            if ($mhs) {
                $all = Lomba::query()
                    ->with(['dosen', 'validasi'])
                    ->where('mahasiswa_id', $mhs->id)
                    ->orderByDesc('tahun')
                    ->latest('updated_at')
                    ->get();

                $data['tahunList'] = $all->pluck('tahun')->filter()->unique()->sortDesc()->values();

                $data['stats'] = [
                    'total' => $all->count(),
                    'nasional_internasional' => $all->whereIn('tingkat', ['nasional', 'internasional'])->count(),
                    'wilayah_lokal' => $all->whereIn('tingkat', ['regional', 'lokal'])->count(),
                    'total_poin' => (int) $all
                        ->filter(fn (Lomba $l) => $l->validasi?->status_dosen === 'disetujui')
                        ->sum(fn (Lomba $l) => (int) ($l->validasi?->poin ?? 0)),
                ];

                $filtered = $all->filter(function (Lomba $l) use ($filters): bool {
                    if ($filters['tingkat'] !== '' && $l->tingkat !== $filters['tingkat']) {
                        return false;
                    }

                    if ($filters['tahun'] !== '' && (string) $l->tahun !== (string) $filters['tahun']) {
                        return false;
                    }

                    if ($filters['status'] !== '') {
                        $status = $l->validasi?->status_dosen ?? 'menunggu';
                        $norm = $status === 'tidak_perlu' ? 'menunggu' : $status;
                        if ($norm !== $filters['status']) {
                            return false;
                        }
                    }

                    if ($filters['q'] !== '') {
                        $q = mb_strtolower($filters['q']);
                        $match = str_contains(mb_strtolower((string) $l->nama_kompetisi), $q)
                            || str_contains(mb_strtolower((string) $l->penyelenggara), $q)
                            || str_contains(mb_strtolower((string) ($l->peringkat_juara ?? '')), $q);
                        if (! $match) {
                            return false;
                        }
                    }

                    return true;
                })->values();

                $data['lomba'] = $filtered;
            }
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('mahasiswa.lomba.index', $data);
    }

    /**
     * Simpan catatan prestasi / lomba baru dari popup modal.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kompetisi' => ['required', 'string', 'max:200'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'tingkat' => ['required', Rule::in(['lokal', 'regional', 'nasional', 'internasional'])],
            'peringkat_juara' => ['nullable', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'dosen_id' => ['nullable', 'exists:dosen,id'],
            'file_bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'nama_kompetisi.required' => 'Nama kompetisi atau lomba wajib diisi.',
            'penyelenggara.required' => 'Penyelenggara wajib diisi.',
            'tingkat.required' => 'Tingkat kompetisi wajib dipilih.',
            'tahun.required' => 'Tahun kompetisi wajib diisi.',
            'file_bukti.mimes' => 'Sertifikat/piagam harus berformat PDF, JPG, JPEG, PNG, atau WEBP.',
            'file_bukti.max' => 'Ukuran file bukti maksimal 10 MB.',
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
            Storage::disk('public')->makeDirectory('bukti-lomba');
            $path = (string) $request->file('file_bukti')->store('bukti-lomba', 'public');
        }

        $dosenId = $request->boolean('tanpa_dosen') ? null : ($validated['dosen_id'] ?? null);

        DB::transaction(function () use ($validated, $mhs, $dosenId, $path): void {
            $lomba = Lomba::create([
                'mahasiswa_id' => $mhs->id,
                'dosen_id' => $dosenId,
                'nama_kompetisi' => $validated['nama_kompetisi'],
                'penyelenggara' => $validated['penyelenggara'],
                'tingkat' => $validated['tingkat'],
                'peringkat_juara' => $validated['peringkat_juara'] ?? null,
                'tahun' => (int) $validated['tahun'],
            ]);

            $lomba->validasi()->create([
                'file_bukti' => $path,
                'status_dosen' => $dosenId ? 'menunggu' : 'tidak_perlu',
                'catatan_revisi' => $dosenId ? null : 'Partisipasi mandiri — menunggu pengesahan Admin Prodi.',
                'poin' => 0,
            ]);
        });

        return redirect()
            ->route('mahasiswa.lomba')
            ->with('status', 'Catatan prestasi "'.$validated['nama_kompetisi'].'" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit catatan prestasi.
     */
    public function edit(Lomba $lomba): View
    {
        $this->authorizeOwner($lomba);
        $lomba->load('validasi');

        $dosenList = collect();
        try {
            DB::connection()->getPdo();
            $dosenList = Dosen::query()->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id');
        } catch (Throwable) {
            $dosenList = collect();
        }

        return view('mahasiswa.lomba.edit', compact('lomba', 'dosenList'));
    }

    /**
     * Perbarui catatan prestasi / lomba.
     */
    public function update(Request $request, Lomba $lomba): RedirectResponse
    {
        $this->authorizeOwner($lomba);

        $validated = $request->validate([
            'nama_kompetisi' => ['required', 'string', 'max:200'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'tingkat' => ['required', Rule::in(['lokal', 'regional', 'nasional', 'internasional'])],
            'peringkat_juara' => ['nullable', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'dosen_id' => ['nullable', 'exists:dosen,id'],
            'file_bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $dosenId = $request->boolean('tanpa_dosen') ? null : ($validated['dosen_id'] ?? null);

        DB::transaction(function () use ($validated, $lomba, $dosenId, $request): void {
            $lomba->update([
                'dosen_id' => $dosenId,
                'nama_kompetisi' => $validated['nama_kompetisi'],
                'penyelenggara' => $validated['penyelenggara'],
                'tingkat' => $validated['tingkat'],
                'peringkat_juara' => $validated['peringkat_juara'] ?? null,
                'tahun' => (int) $validated['tahun'],
            ]);

            $validasiData = [];
            if ($request->hasFile('file_bukti')) {
                Storage::disk('public')->makeDirectory('bukti-lomba');
                $validasiData['file_bukti'] = (string) $request->file('file_bukti')->store('bukti-lomba', 'public');
            }

            if ($lomba->validasi) {
                if ($lomba->validasi->status_dosen === 'revisi') {
                    $validasiData['status_dosen'] = $dosenId ? 'menunggu' : 'tidak_perlu';
                }
                if (! empty($validasiData)) {
                    $lomba->validasi->update($validasiData);
                }
            } else {
                $lomba->validasi()->create([
                    'file_bukti' => $validasiData['file_bukti'] ?? '',
                    'status_dosen' => $dosenId ? 'menunggu' : 'tidak_perlu',
                    'poin' => 0,
                ]);
            }
        });

        return redirect()
            ->route('mahasiswa.lomba')
            ->with('status', 'Catatan prestasi "'.$validated['nama_kompetisi'].'" berhasil diperbarui.');
    }

    /**
     * Hapus catatan prestasi milik mahasiswa.
     */
    public function destroy(Lomba $lomba): RedirectResponse
    {
        $this->authorizeOwner($lomba);
        $nama = $lomba->nama_kompetisi;

        DB::transaction(function () use ($lomba): void {
            $lomba->validasi()?->delete();
            $lomba->delete();
        });

        return redirect()
            ->route('mahasiswa.lomba')
            ->with('status', 'Catatan prestasi "'.$nama.'" berhasil dihapus.');
    }

    /**
     * Pastikan lomba milik mahasiswa yang sedang login.
     */
    private function authorizeOwner(Lomba $lomba): void
    {
        $lomba->loadMissing('mahasiswa');
        if ($lomba->mahasiswa?->pengguna_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke catatan prestasi ini.');
        }
    }
}
