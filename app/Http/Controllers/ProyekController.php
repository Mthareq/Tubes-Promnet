<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Proyek;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ProyekController extends Controller
{
    /**
     * Tampilkan daftar pengalaman proyek milik mahasiswa yang sedang login.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jenis' => trim((string) $request->query('jenis', '')),
            'status' => trim((string) $request->query('status', '')),
        ];

        $data = [
            'proyek' => collect(),
            'dosenList' => collect(),
            'stats' => [
                'total' => 0,
                'terverifikasi' => 0,
                'menunggu' => 0,
                'mandiri' => 0,
            ],
            'filters' => $filters,
            'dbError' => false,
        ];

        try {
            DB::connection()->getPdo();

            $data['dosenList'] = Dosen::query()
                ->orderBy('nama_lengkap')
                ->pluck('nama_lengkap', 'id');

            $mhs = Mahasiswa::query()->where('pengguna_id', Auth::id())->first();

            if ($mhs) {
                $all = Proyek::query()
                    ->with(['dosen', 'validasi'])
                    ->where('mahasiswa_id', $mhs->id)
                    ->latest('updated_at')
                    ->get();

                $data['stats'] = [
                    'total' => $all->count(),
                    'terverifikasi' => $all->filter(fn (Proyek $p) => $p->validasi?->status_dosen === 'disetujui')->count(),
                    'menunggu' => $all->filter(fn (Proyek $p) => ($p->validasi?->status_dosen ?? 'menunggu') === 'menunggu')->count(),
                    'mandiri' => $all->where('jenis', 'mandiri')->count(),
                ];

                $filtered = $all->filter(function (Proyek $p) use ($filters): bool {
                    if ($filters['jenis'] !== '' && $p->jenis !== $filters['jenis']) {
                        return false;
                    }

                    if ($filters['status'] !== '') {
                        $status = $p->validasi?->status_dosen ?? 'menunggu';
                        if ($status !== $filters['status']) {
                            return false;
                        }
                    }

                    if ($filters['q'] !== '') {
                        $q = mb_strtolower($filters['q']);
                        $match = str_contains(mb_strtolower((string) $p->judul_proyek), $q)
                            || str_contains(mb_strtolower((string) $p->peran), $q)
                            || str_contains(mb_strtolower((string) ($p->deskripsi ?? '')), $q);
                        if (! $match) {
                            return false;
                        }
                    }

                    return true;
                })->values();

                $data['proyek'] = $filtered;
            }
        } catch (Throwable) {
            $data['dbError'] = true;
        }

        return view('mahasiswa.proyek.index', $data);
    }

    /**
     * Tampilkan form tambah pengalaman proyek.
     */
    public function create(): View
    {
        $dosenList = collect();
        try {
            DB::connection()->getPdo();
            $dosenList = Dosen::query()->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id');
        } catch (Throwable) {
            $dosenList = collect();
        }

        return view('mahasiswa.proyek.create', compact('dosenList'));
    }

    /**
     * Simpan pengalaman proyek baru beserta dokumen bukti validasi.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul_proyek' => ['required', 'string', 'max:200'],
            'jenis' => ['required', Rule::in(['penelitian', 'pengabdian', 'mandiri'])],
            'peran' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:50'],
            'dosen_id' => ['nullable', 'exists:dosen,id'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'file_bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'judul_proyek.required' => 'Judul proyek wajib diisi.',
            'jenis.required' => 'Jenis proyek wajib dipilih.',
            'peran.required' => 'Peran dalam proyek wajib diisi.',
            'durasi.required' => 'Durasi proyek wajib diisi.',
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
            Storage::disk('public')->makeDirectory('bukti-proyek');
            $path = (string) $request->file('file_bukti')->store('bukti-proyek', 'public');
        }

        DB::transaction(function () use ($validated, $mhs, $path): void {
            $proyek = Proyek::create([
                'mahasiswa_id' => $mhs->id,
                'dosen_id' => $validated['jenis'] === 'mandiri' ? null : ($validated['dosen_id'] ?? null),
                'judul_proyek' => $validated['judul_proyek'],
                'jenis' => $validated['jenis'],
                'peran' => $validated['peran'],
                'durasi' => $validated['durasi'],
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            $proyek->validasi()->create([
                'file_bukti' => $path,
                'status_dosen' => $validated['jenis'] === 'mandiri' ? 'tidak_perlu' : 'menunggu',
                'poin' => 0,
            ]);
        });

        return redirect()
            ->route('mahasiswa.proyek')
            ->with('status', 'Pengalaman proyek "'.$validated['judul_proyek'].'" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit pengalaman proyek.
     */
    public function edit(Proyek $proyek): View
    {
        $this->authorizeOwner($proyek);
        $proyek->load('validasi');

        $dosenList = collect();
        try {
            DB::connection()->getPdo();
            $dosenList = Dosen::query()->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id');
        } catch (Throwable) {
            $dosenList = collect();
        }

        return view('mahasiswa.proyek.edit', compact('proyek', 'dosenList'));
    }

    /**
     * Perbarui data pengalaman proyek.
     */
    public function update(Request $request, Proyek $proyek): RedirectResponse
    {
        $this->authorizeOwner($proyek);

        $validated = $request->validate([
            'judul_proyek' => ['required', 'string', 'max:200'],
            'jenis' => ['required', Rule::in(['penelitian', 'pengabdian', 'mandiri'])],
            'peran' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:50'],
            'dosen_id' => ['nullable', 'exists:dosen,id'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'file_bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        DB::transaction(function () use ($validated, $proyek, $request): void {
            $proyek->update([
                'dosen_id' => $validated['jenis'] === 'mandiri' ? null : ($validated['dosen_id'] ?? null),
                'judul_proyek' => $validated['judul_proyek'],
                'jenis' => $validated['jenis'],
                'peran' => $validated['peran'],
                'durasi' => $validated['durasi'],
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            $validasiData = [];
            if ($request->hasFile('file_bukti')) {
                Storage::disk('public')->makeDirectory('bukti-proyek');
                $validasiData['file_bukti'] = (string) $request->file('file_bukti')->store('bukti-proyek', 'public');
            }

            if ($proyek->validasi) {
                if ($proyek->validasi->status_dosen === 'revisi') {
                    $validasiData['status_dosen'] = $validated['jenis'] === 'mandiri' ? 'tidak_perlu' : 'menunggu';
                }
                if (! empty($validasiData)) {
                    $proyek->validasi->update($validasiData);
                }
            } else {
                $proyek->validasi()->create([
                    'file_bukti' => $validasiData['file_bukti'] ?? '',
                    'status_dosen' => $validated['jenis'] === 'mandiri' ? 'tidak_perlu' : 'menunggu',
                    'poin' => 0,
                ]);
            }
        });

        return redirect()
            ->route('mahasiswa.proyek')
            ->with('status', 'Pengalaman proyek "'.$validated['judul_proyek'].'" berhasil diperbarui.');
    }

    /**
     * Hapus pengalaman proyek milik mahasiswa.
     */
    public function destroy(Proyek $proyek): RedirectResponse
    {
        $this->authorizeOwner($proyek);
        $judul = $proyek->judul_proyek;

        DB::transaction(function () use ($proyek): void {
            $proyek->validasi()?->delete();
            $proyek->delete();
        });

        return redirect()
            ->route('mahasiswa.proyek')
            ->with('status', 'Pengalaman proyek "'.$judul.'" berhasil dihapus.');
    }

    /**
     * Pastikan proyek milik mahasiswa yang sedang login.
     */
    private function authorizeOwner(Proyek $proyek): void
    {
        $proyek->loadMissing('mahasiswa');
        if ($proyek->mahasiswa?->pengguna_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke proyek ini.');
        }
    }
}
